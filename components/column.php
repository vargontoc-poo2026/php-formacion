<?php

class Column
{

    public function __construct(
        private readonly string $key,
        private readonly string $text,
        private readonly string $class,
        private readonly bool $sortable
    ) {}

    public function toHtml(): string
    {
        return "<th id='c-{$this->key}' class='{$this->class}'>"
            . $this->text
            . $this->sortable ? '<span></span>' : ''
            . "</th>";
    }
}
