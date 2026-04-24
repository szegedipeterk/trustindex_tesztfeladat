<?php

namespace App\Form\Handler;

use Symfony\Component\Form\FormInterface;

class FormResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?FormInterface $form = null,
    ) {
    }
}
