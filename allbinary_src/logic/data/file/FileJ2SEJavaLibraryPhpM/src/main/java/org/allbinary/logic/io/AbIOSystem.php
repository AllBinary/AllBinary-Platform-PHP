<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class AbIOSystem extends \java\lang\Object_ {
    public $type = null;
    public static $jci_AbIOSystem = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbIOSystem) {
            return;
        }
        self::$jci_AbIOSystem = true;
        self::$instance = (new \org\allbinary\logic\io\AbIOSystem())->jinit_AbIOSystem_0();
    }

    public function initFields_AbIOSystem() {
        $this->type = 'java.io';
        return $this;
    }

    public function jinit_AbIOSystem_0() {
        $this->jinit_Object_0();
        $this->initFields_AbIOSystem();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getType_0() {
        return $this->type;
    }
    public function isType_1($type) {
        if ((\JS::compareTo_1($this->type, $type) == 0)) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\logic\io\AbIOSystem::jclinit();

