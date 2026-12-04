<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** ADDRESS (address_id, add_type, city, street, zip_code). Customers point to it with CUSTOMER.address_id. */
final class Addresses extends Table
{
    public const TYPES = ['Home', 'Work', 'Other'];

    /** Reads and checks the address fields (also used by Customers when a new address is typed there). */
    public static function read(Form $form): array
    {
        return [
            'add_type' => $form->choice('add_type', 'Address type', self::TYPES),
            'street' => $form->text('street', 'Street', 100),
            'city' => $form->text('city', 'City', 60),
            'zip_code' => $form->zip('zip_code', 'ZIP code'),
        ];
    }

    public static function insert(array $a): int
    {
        Database::run('INSERT INTO ADDRESS (add_type, city, street, zip_code) VALUES (?, ?, ?, ?)',
            [$a['add_type'], $a['city'], $a['street'], $a['zip_code']]);
        return Database::lastId();
    }

    public function save(Form $form): Result
    {
        $id = $form->editId();
        $a = self::read($form);
        if ($form->failed()) {
            return Result::fix($form);
        }
        if ($id === null) {
            self::insert($a);
        } else {
            Database::run('UPDATE ADDRESS SET add_type = ?, city = ?, street = ?, zip_code = ? WHERE address_id = ?',
                [$a['add_type'], $a['city'], $a['street'], $a['zip_code'], $id]);
        }
        return Result::done("Address saved: {$a['street']}, {$a['city']}.");
    }

    public function delete(Form $form): Result
    {
        $id = $form->editId() ?? 0;
        $people = $this->count('SELECT COUNT(*) FROM CUSTOMER WHERE address_id = ?', [$id]);
        if ($people > 0) {
            return Result::no(Html::plural($people, 'customer lives', 'customers live') . ' here, so this address cannot be deleted.');
        }
        Database::run('DELETE FROM ADDRESS WHERE address_id = ?', [$id]);
        return Result::done('Address deleted.');
    }
}
