<?php

namespace PHPFramework;

use Valitron\Validator;

class Model
{

protected array $fillable = [];
public array $attributes = [];
protected array $rules = [];
protected array $errors = [];

public function loadData(): void
{
    $data =request()->getData();
    foreach ($this->fillable as $field) {
        if (isset($data[$field])) {
            $this->attributes[$field] = $data[$field];
        } else {
            $this->attributes[$field] = '';
        }
    }
}

public function validate($data = [], $rules = []): bool
{
    if (!$data) {
        $data = $this->attributes;
    }
    if (!$rules) {
        $rules = $this->rules;
    }
    $validator = new Validator($data);
    $validator->rules($rules);
    if ($validator->validate()) {
        return true;
    } else {
        $this->errors = $validator->errors();
        return false;

    }

}
}