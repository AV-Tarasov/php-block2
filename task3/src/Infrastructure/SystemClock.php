<?php

class SystemClock implements ClockInterface{
    public function now(): DateTimeImmutable{
        return new DateTimeImmutable();
    }
}
