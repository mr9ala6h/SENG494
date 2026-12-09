<?php

class Doctor extends Model
{
    protected string $table = 'doctors';
    protected array $fillable = ['name', 'specialty', 'email', 'phone'];
}
