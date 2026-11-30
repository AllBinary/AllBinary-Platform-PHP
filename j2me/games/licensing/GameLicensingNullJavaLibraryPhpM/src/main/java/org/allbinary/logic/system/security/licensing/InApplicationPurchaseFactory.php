<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class InApplicationPurchaseFactory extends \java\lang\Object_ {
    public static $jci_InApplicationPurchaseFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InApplicationPurchaseFactory) {
            return;
        }
        self::$jci_InApplicationPurchaseFactory = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\InApplicationPurchaseFactory())->jinit_InApplicationPurchaseFactory_0();
    }

    public function initFields_InApplicationPurchaseFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_InApplicationPurchaseFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InApplicationPurchaseFactory();
        return $this;
    }
    public function init_2($anyType, $stateObject) {
    }
    public function onCreate_2($anyType, $stateObject) {
    }
    public function onStart_0() {
    }
    public function onResult_3($requestCode, $resultCode, $data) {
    }
    public function onSaveState_1($anyType) {
    }
    public function onStop_0() {
    }
    public function onDestroy_0() {
    }
    public function purchase_1($lockableFeature) {
    }
    public function isPurchased_1($lockableFeature) {
        return false;
    }
    public function add_1($lockableFeature) {
    }
    public function getUserName_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function isEnabled_0() {
        return false;
    }
}

\org\allbinary\logic\system\security\licensing\InApplicationPurchaseFactory::jclinit();

