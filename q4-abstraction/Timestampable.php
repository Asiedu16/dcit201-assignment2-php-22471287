//Justina Asiedu

//22471287

//q4-abstraction

<?php

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}