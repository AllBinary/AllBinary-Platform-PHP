<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class CachePolicy extends \java\lang\Object_ {
    public $name = null;
    public $maxTime = 0;
    public $maxSize = 0;
    public static $jci_CachePolicy = false;

    public static function jclinit() {
        if (self::$jci_CachePolicy) {
            return;
        }
        self::$jci_CachePolicy = true;
    }

    public function initFields_CachePolicy() {
        return $this;
    }
    public function jinit_CachePolicy_3($name, $maxTime, $maxSize) {
        $this->jinit_Object_0();
        $this->initFields_CachePolicy();
        $this->name = $name;
        $this->setMaxTime_1($maxTime);
        $this->setMaxSize_1($maxSize);
        return $this;
    }
    public function getMaxTime_0() {
        return $this->maxTime;
    }
    public function setMaxTime_1($maxTime) {
        $this->maxTime = $maxTime;
    }
    public function getMaxSize_0() {
        return $this->maxSize;
    }
    public function setMaxSize_1($maxSize) {
        $this->maxSize = $maxSize;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\logic\util\cache\CachePolicy::jclinit();

