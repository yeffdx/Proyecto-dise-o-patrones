<?php
// patterns/behavioral/Subject.php

require_once 'IObserver.php';

abstract class Subject {
    private $observers = [];

    public function attach(IObserver $observer): void {
        $this->observers[] = $observer;
    }

    public function detach(IObserver $observer): void {
        $key = array_search($observer, $this->observers, true);
        if ($key !== false) {
            unset($this->observers[$key]);
        }
    }

    public function notify(string $message): void {
        foreach ($this->observers as $observer) {
            $observer->update($message);
        }
    }
}