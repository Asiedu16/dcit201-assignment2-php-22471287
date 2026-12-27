//Justina Asiedu

//22471287

//q4-abstraction

<?php

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

