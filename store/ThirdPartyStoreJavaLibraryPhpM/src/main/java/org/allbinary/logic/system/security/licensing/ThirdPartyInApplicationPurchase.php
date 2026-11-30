<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class ThirdPartyInApplicationPurchase extends \java\lang\Object_ implements \org\allbinary\logic\system\security\licensing\ThirdPartyInApplicationPurchaseInterface {
    public static $jci_ThirdPartyInApplicationPurchase = false;

    public static function jclinit() {
        if (self::$jci_ThirdPartyInApplicationPurchase) {
            return;
        }
        self::$jci_ThirdPartyInApplicationPurchase = true;
    }

    public function initFields_ThirdPartyInApplicationPurchase() {
        return $this;
    }

    public function jinit_ThirdPartyInApplicationPurchase_0() {
        $this->jinit_Object_0();
        $this->initFields_ThirdPartyInApplicationPurchase();
        return $this;
    }
    public function isPurchased_1($lockableFeature) {
        return false;
    }
    public function onCreate_2($anyType, $stateObject) {
    }
    public function onDestroy_0() {
    }
    public function onStart_0() {
    }
    public function onActivityResult_3($requestCode, $resultCode, $dataObject) {
    }
    public function onSaveInstanceState_1($anyType) {
    }
    public function onStop_0() {
    }
    public function requestPurchase_1($lockableFeature) {
    }
    public function requestReceipts_0() {
    }
    public function add_1($lockableFeature) {
    }
    public function getUserName_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function isEnabled_0() {
        return false;
    }
    public function requestProducts_0() {
    }
}

\org\allbinary\logic\system\security\licensing\ThirdPartyInApplicationPurchase::jclinit();

