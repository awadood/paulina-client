<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\Bill;
use App\Models\Journal;
use App\Models\User;
use Paulina\Booking\Exceptions\InvalidJournalException;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * CancelService assists preparing the data for reversing the transactions.
 *
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class CancelService
{
    private const VOUCHERS = [
        Journal::TX_BRV => Journal::TX_BPV,
        Journal::TX_CRV => Journal::TX_CPV,
        Journal::TX_JV => Journal::TX_JV,
    ];

    private IBillRepository $repository;

    public function __construct(IBillRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * It marks the bill as canceled. It generates the one or more vouchers to
     * reverse the trasactions of the bill. The tables bills, journals,
     * journal_entries are updated.
     *
     * @param int $clientId
     * @param \App\Models\User $user
     * @param array $data
     * @return \App\Models\Bill
     */
    public function cancelBill(User $user, Bill $bill, string $reason): Bill
    {
        $journals = $this->repository->findJournals($bill->id);
        if ($journals->count() === 0) {
            throw new InvalidJournalException;
        }

        //mark bill as canceled
        $bill->is_canceled = true;
        $bill->notes = $reason;

        //prepare vouchers for reversing transactions
        $vouchers = [];
        foreach ($bill->journals as $journal) {
            $arrJournal = collect($journal->toArray())->except(['id', 'created_at', 'updated_at'])->toArray();
            $arrJournal['user_id'] = $user->id;
            $arrJournal['user_name'] = $user->name;
            $arrJournal['narration'] = 'canceling the bill';
            $arrJournal['tx_type'] = self::VOUCHERS[$arrJournal['tx_type']];

            $entries = [];
            foreach ($journal->entries as $entry) {
                $arrEntry = collect($entry->toArray())->except(['id', 'created_at', 'updated_at'])->toArray();
                //swap debit with debit
                $tmp = $arrEntry['debit'];
                $arrEntry['debit'] = $arrEntry['credit'];
                $arrEntry['credit'] = $tmp;

                //swap dr_id with cr_id
                $tmp = $arrEntry['dr_id'];
                $arrEntry['dr_id'] = $arrEntry['cr_id'];
                $arrEntry['cr_id'] = $tmp;

                $entries[] = $arrEntry;
            }
            $vouchers[] = ['journal' => $arrJournal, 'entries' => $entries];
        }

        $this->checkGeneralJournalHealth($vouchers);

        return $this->repository->cancelBill($bill, $vouchers);
    }

    /**
     * ensures the debit amount equals credit amount for each voucher
     *
     * @param array $vouchers
     * @throws \Paulina\Boooking\Exceptions\InvalidJournalException
     */
    private function checkGeneralJournalHealth(array $vouchers)
    {
        foreach ($vouchers as $voucher) {
            $credit = collect($voucher['entries'])->sum('credit');
            $debit = collect($voucher['entries'])->sum('debit');

            if (round($credit, 2) !== round($debit, 2)) {
                $message = trans('system.bill.invalid_journal', ['debit' => $debit, 'credit' => $credit]);
                throw new InvalidJournalException($message);
            }
        }
    }
}
