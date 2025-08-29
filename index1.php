<?php

class QuadraticEquation
{
    // Private data fields
    private $a;
    private $b;
    private $c;

    // Constructor
    public function __construct($a, $b, $c)
    {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    // Getter methods
    public function getA()
    {
        return $this->a;
    }

    public function getB()
    {
        return $this->b;
    }

    public function getC()
    {
        return $this->c;
    }

    // Method to get discriminant
    public function getDiscriminant()
    {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    // Method to get root 1
    public function getRoot1()
    {
        $d = $this->getDiscriminant();
        if ($d < 0 || $this->a == 0) {
            return null; // No real root or not a quadratic equation
        }
        return (-$this->b + sqrt($d)) / (2 * $this->a);
    }

    // Method to get root 2
    public function getRoot2()
    {
        $d = $this->getDiscriminant();
        if ($d < 0 || $this->a == 0) {
            return null; // No real root or not a quadratic equation
        }
        return (-$this->b - sqrt($d)) / (2 * $this->a);
    }
}
