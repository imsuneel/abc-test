1. Item Master (Add Only)
Fields: name, price, description
Validations:
name → required, min length 2
price → required, numeric, greater than 0
description → optional

Display Success or error message

2. Contact Master (Add Only)
Fields: company_name, phone, email, contact_person_name, contact_person_mobile, contact_person_email, GSTIN, address, city, state

Validations:
All required
Phone numbers → numeric only
Email → must be valid format
GSTIN → must be 15 characters

Display or error message in JSON

3. Create Invoice (Add Only)
Fields:
contact_id (select from contacts table)
inv_date (current date by default)
multiple items with: item_id, qty, price

System should:
Auto-generate inv_no (format: INV0001, INV0002, etc.)
Calculate each item sub_total = qty × price
Calculate grand_total = sum of sub_totals

Validations:
Contact must exist
should not add duplicate item
Qty & price must be > 0