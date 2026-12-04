<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/**
 * CUSTOMER (cust_id, cust_name, address_id).
 * The form can pick an existing address, or (address_id = "new") type a new one:
 * then the ADDRESS row and the CUSTOMER row are saved together in one transaction.
 */
final class Customers extends Table
{
    public function save(Form $form): Result
    {
        $id = $form->editId();
        $name = $form->text('cust_name', 'Customer name', 80);
        if ($name !== null && $this->taken('CUSTOMER', 'cust_name', 'cust_id', $name, $id)) {
            $form->error('cust_name', "$name is already a customer.");
        }
        $newAddress = $form->raw('address_id') === 'new';
        $addressId = null;
        $address = [];
        if ($newAddress) {
            $address = Addresses::read($form);
        } else {
            $addressId = $form->existing('address_id', 'Address', 'ADDRESS', 'address_id');
        }
        if ($form->failed()) {
            return Result::fix($form);
        }
        Database::transaction(function () use ($id, $name, $newAddress, $address, &$addressId): void {
            if ($newAddress) {
                $addressId = Addresses::insert($address);
            }
            if ($id === null) {
                Database::run('INSERT INTO CUSTOMER (cust_name, address_id) VALUES (?, ?)', [$name, $addressId]);
            } else {
                Database::run('UPDATE CUSTOMER SET cust_name = ?, address_id = ? WHERE cust_id = ?', [$name, $addressId, $id]);
            }
        });
        return Result::done("$name saved" . ($newAddress ? ' with a new address.' : '.'));
    }

    public function delete(Form $form): Result
    {
        $id = $form->editId() ?? 0;
        $orders = $this->count('SELECT COUNT(*) FROM ORDERS WHERE cust_id = ?', [$id]);
        if ($orders > 0) {
            return Result::no('This customer has ' . Html::plural($orders, 'order', 'orders') . ', so they stay (ON DELETE RESTRICT).');
        }
        Database::run('DELETE FROM CUSTOMER WHERE cust_id = ?', [$id]);
        return Result::done('Customer deleted. Their address is kept for anyone else living there.');
    }
}
