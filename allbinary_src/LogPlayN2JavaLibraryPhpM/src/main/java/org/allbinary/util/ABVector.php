<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABVector extends \java\util\Vector {
    public static $jci_ABVector = false;

    public static function jclinit() {
        if (self::$jci_ABVector) {
            return;
        }
        self::$jci_ABVector = true;
    }

    public function initFields_ABVector() {
        return $this;
    }

    public function jinit_ABVector_0() {
        $this->jinit_Vector_0();
        $this->initFields_ABVector();
        return $this;
    }
    public function ensureCapacity_1($minCapacity) {
        parent::ensureCapacity_1($minCapacity);
    }
    public function capacity_0() {
        return parent::capacity_0();
    }
    public function size_0() {
        return parent::size_0();
    }
    public function isEmpty_0() {
        return parent::isEmpty_0();
    }
    public function contains_1($obj) {
        return parent::contains_1($obj);
    }
    public function indexOf_1($obj) {
        return parent::indexOf_1($obj);
    }
    public function lastIndexOf_1($obj) {
        return parent::lastIndexOf_1($obj);
    }
    public function elementAt_1($index) {
        return parent::elementAt_1($index);
    }
    public function firstElement_0() {
        return parent::firstElement_0();
    }
    public function lastElement_0() {
        return parent::lastElement_0();
    }
    public function setElementAt_2_E_int($obj, $index) {
        parent::setElementAt_2($obj, $index);
    }
    public function removeElementAt_1($index) {
        parent::removeElementAt_1($index);
    }
    public function addElement_1_E($obj) {
        parent::addElement_1($obj);
    }
    public function insertElementAt_2_E_int($obj, $index) {
        parent::insertElementAt_2($obj, $index);
    }
    public function removeElement_1($obj) {
        return parent::removeElement_1($obj);
    }
    public function removeAllElements_0() {
        parent::removeAllElements_0();
    }
    public function clone_0() {
        return parent::clone_0();
    }
    public function toArray_0() {
        return parent::toArray_0();
    }
    public function set_2($index, $element) {
        return parent::set_2($index, $element);
    }
    public function add_1($element) {
        return parent::add_1($element);
    }
    public function remove_1_Any($obj) {
        return parent::remove_1($obj);
    }
    public function add_2($index, $element) {
        parent::add_2($index, $element);
    }
    public function remove_1_int($index) {
        return parent::remove_1($index);
    }
    public function clear_0() {
        parent::clear_0();
    }
    public function equals_1($obj) {
        return parent::equals_1($obj);
    }
    public function hashCode_0() {
        return parent::hashCode_0();
    }
    public function toString_0() {
        return parent::toString_0();
    }
    public function removeRange_2($fromIndex, $toIndex) {
        parent::removeRange_2($fromIndex, $toIndex);
    }
    public function setElementAt_2_Any_int($a1, $a2) {
        return parent::setElementAt_2($a1, $a2);
    }
    public function setElementAt_2($a1, $a2) {
        if (\JR::isInt($a2)) {
            return $this->setElementAt_2_E_int($a1, $a2);
        }
        if (\JR::isInt($a2)) {
            return $this->setElementAt_2_Any_int($a1, $a2);
        }
        return $this->setElementAt_2_E_int($a1, $a2);
    }
    public function addElement_1_Any($a1) {
        return parent::addElement_1($a1);
    }
    public function addElement_1($a1) {
        return $this->addElement_1_E($a1);
    }
    public function insertElementAt_2_Any_int($a1, $a2) {
        return parent::insertElementAt_2($a1, $a2);
    }
    public function insertElementAt_2($a1, $a2) {
        if (\JR::isInt($a2)) {
            return $this->insertElementAt_2_E_int($a1, $a2);
        }
        if (\JR::isInt($a2)) {
            return $this->insertElementAt_2_Any_int($a1, $a2);
        }
        return $this->insertElementAt_2_E_int($a1, $a2);
    }
    public function remove_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->remove_1_int($a1);
        }
        return $this->remove_1_Any($a1);
    }
}

\org\allbinary\util\ABVector::jclinit();

