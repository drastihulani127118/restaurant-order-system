# Milestone 1: Restaurant Order Management System

## Problem statement
Restaurants that note orders on paper can lose slips, make billing mistakes and find it hard to track which orders are pending. This web application records orders, calculates totals and tracks each order's status.

## Scope
**In scope:** create, view, update and delete orders; order status; validation; search; filter by date range and status; dashboard; quick status update; menu price suggestions; printable bill.
**Out of scope:** login and roles, online payment, inventory, menu management.
**Users:** restaurant staff.

## Modules
1. Order entry
2. Order list
3. Order details and status update
4. Edit / delete
5. Search and filter
6. Dashboard and kitchen queue
7. Bill printing

## Database design
One order has many items (1 : N).

**orders**

| Field | Type | Rule |
|---|---|---|
| id | BIGINT | Primary key |
| order_number | VARCHAR(40) | Unique, auto-generated |
| customer_ref | VARCHAR(100) | Required |
| ordered_at | DATETIME | Required |
| total_amount | DECIMAL(10,2) | Calculated |
| status | ENUM | placed, preparing, served, cancelled |
| created_at, updated_at | TIMESTAMP | Automatic |

**order_items**

| Field | Type | Rule |
|---|---|---|
| id | BIGINT | Primary key |
| order_id | BIGINT | Foreign key to orders, cascade delete |
| item_name | VARCHAR(100) | Required |
| quantity | INT | 1 to 100 |
| price | DECIMAL(8,2) | 1 to 10000 |
| created_at, updated_at | TIMESTAMP | Automatic |

## Required fields
Customer/table reference, order date and time, status, and at least one item with name, quantity and price.

## Page and navigation design

| Page | URL | Goes to |
|---|---|---|
| Dashboard (home) | /dashboard | Orders, New, Details |
| Order list | /orders | New, View, Edit, Delete |
| New order | /orders/create | Order details |
| Order details | /orders/{id} | Edit, Delete, Back |
| Edit order | /orders/{id}/edit | Order details |

Top navigation on every page: **Dashboard**, **Orders** and **New Order**.
