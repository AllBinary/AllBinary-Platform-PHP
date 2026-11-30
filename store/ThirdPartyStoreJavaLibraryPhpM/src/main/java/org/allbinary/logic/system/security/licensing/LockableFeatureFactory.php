<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LockableFeatureFactory extends \java\lang\Object_ {
    public $list = null;
    public static $jci_LockableFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LockableFeatureFactory) {
            return;
        }
        self::$jci_LockableFeatureFactory = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\LockableFeatureFactory())->jinit_LockableFeatureFactory_0();
    }

    public function initFields_LockableFeatureFactory() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_LockableFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LockableFeatureFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getList_0() {
        return $this->list;
    }
}

\org\allbinary\logic\system\security\licensing\LockableFeatureFactory::jclinit();

