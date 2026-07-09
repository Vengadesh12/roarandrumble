<form method="POST" action="/invoice">
@csrf

<input name="invoice_no" placeholder="Invoice No">
<input name="customer_name" placeholder="Customer Name">

<h3>Items</h3>

<div>
    <input name="items[0][charge]" placeholder="Charge">
    <input name="items[0][qty]" placeholder="Qty">
    <input name="items[0][rate]" placeholder="Rate">
</div>

<button type="submit">Save</button>
</form>
