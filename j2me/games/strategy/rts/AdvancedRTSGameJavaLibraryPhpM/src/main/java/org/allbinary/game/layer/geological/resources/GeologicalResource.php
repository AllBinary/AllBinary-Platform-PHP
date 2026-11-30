<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geological\resources;

class GeologicalResource extends \java\lang\Object_ {
    public $total = 0;
    public $initTotal = 0;
    public static $jci_GeologicalResource = false;

    public static function jclinit() {
        if (self::$jci_GeologicalResource) {
            return;
        }
        self::$jci_GeologicalResource = true;
    }

    public function initFields_GeologicalResource() {
        return $this;
    }
    public function jinit_GeologicalResource_1($initTotal) {
        $this->jinit_Object_0();
        $this->initFields_GeologicalResource();
        $this->initTotal = $initTotal;
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->setTotal_1($this->initTotal);
    }
    public function add_1($value) {
        $max = \java\lang\Integer::$MAX_VALUE;
        if ((\JR::i32($this->getTotal_0() + $value) > $max)) {
            $this->setTotal_1($max);
        } else {
            $this->setTotal_1(\JR::i32($this->getTotal_0() + $value));
        }
    }
    public function remove_1($value) {
        if ((\JR::i32($this->getTotal_0() - $value) < 0)) {
            $this->setTotal_1(0);
        } else {
            $this->setTotal_1(\JR::i32($this->getTotal_0() - $value));
        }
    }
    public function getTotal_0() {
        return $this->total;
    }
    public function setTotal_1($total) {
        $this->total = $total;
    }
}

\org\allbinary\game\layer\geological\resources\GeologicalResource::jclinit();

