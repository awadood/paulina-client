<p align="center" style="padding-top: 50px; padding-bottom: 50px">
<a href="https://paulina.care" target="_blank"><img src="../../public/full-logo.svg" width="400"></a></p>

## About Bookings & Bill Generation

This package allows to manage bookings and bill creations. This file will list a comprehensive guide and rules for the billing.

The following are JSONs for sample purposes.

/_
select _ from coa_level_3;
select _ from bookings;
select _ from products;
select _ from product_stocks;
select _ from product_stock_items;
select _ from product_stock_item_statuses;
select _ from payment_statuses;
select \* from services;

select _ from cashbooks;
select _ from cashbook_entries where cashbook_id = 41;

delete from cashbook_entries;
delete from cashbooks;

update bookings set payment_status = 'UNPAID' where id in (97, 98, 99);
\*/

## /\*

## Use Case 1 - sell one service on cash

{
"tx_date": "2022-12-10",
"services": [
{
"booking_id": 40,
"final_price": 434.42
}
],
"products": [],
"discount": null,
"promotion": null,
"payment": {
"cash": 434.42,
"credit_card": 0,
"debit_card": 0
},
"customer_id": 1,
"notes": null
}

---

## Use Case 2 - sell two services on cash

{
"tx_date": "2022-12-10",
"services": [
{
"booking_id": 40,
"final_price": 434.42
},
{
"booking_id": 41,
"final_price": 362.94
}
],
"products": [],
"discount": null,
"promotion": null,
"payment": {
"cash": 2397.36,
"credit_card": 0,
"debit_card": 0
},
"customer_id": 1,
"notes": null
}

---

## Use Case 3 - sell two services and two products on cash

{
"tx_date": "2022-12-10",
"services": [
{
"booking_id": 40,
"final_price": 434.42
},
{
"booking_id": 41,
"final_price": 362.94
}
],
"products": [
{
"product_id": 1,
"quantity": 1,
"final_price": 1500
},
{
"product_id": 2,
"quantity": 2,
"final_price": 800
}
],
"discount": null,
"promotion": null,
"payment": {
"cash": 3197.36,
"credit_card": 0,
"debit_card": 0
},
"customer_id": 1,
"notes": null
}

---

## Use Case 4 - sell two products on cash

{
"tx_date": "2022-12-10",
"services": [],
"products": [
{
"product_id": 1,
"quantity": 1,
"final_price": 1500
},
{
"product_id": 2,
"quantity": 2,
"final_price": 800
}
],
"discount": null,
"promotion": null,
"payment": {
"cash": 2300,
"credit_card": 0,
"debit_card": 0
},
"customer_id": 1,
"notes": null
}

{
"tx_date": "2022-12-10",
"services": [
{
"booking_id": 40,
"final_price": 434.42
},
{
"booking_id": 41,
"final_price": 362.94
}
],
"products": [
{
"product_id": 1,
"quantity": 1,
"final_price": 1500
},
{
"product_id": 2,
"quantity": 2,
"final_price": 800
}
],
"discount": null,
"promotion": null,
"payment": {
"cash": 3097.36,
"credit_card": 0,
"debit_card": 0
},
"customer_id": 1,
"notes": null
}

\*/
