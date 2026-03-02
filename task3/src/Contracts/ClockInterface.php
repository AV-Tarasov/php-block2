<?php

interface ClockInterface
{
    public function now(): DateTimeImmutable;
}