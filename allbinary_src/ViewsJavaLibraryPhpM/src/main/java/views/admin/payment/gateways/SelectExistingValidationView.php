<?php
// Generated Code Do Not Modify
namespace views\admin\payment\gateways;

class SelectExistingValidationView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_SelectExistingValidationView = false;

    public static function jclinit() {
        if (self::$jci_SelectExistingValidationView) {
            return;
        }
        self::$jci_SelectExistingValidationView = true;
    }

    public function initFields_SelectExistingValidationView() {
        return $this;
    }
    public function jinit_SelectExistingValidationView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_SelectExistingValidationView();
        return $this;
    }
    public function isValid_0() {
        return true;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('validationInfo'));
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function toXmlNode_1($document) {
        return null;
    }
    public function view_0() {
        return (new \views\admin\payment\gateways\SelectExistingView())->jinit_SelectExistingView_1($this->getTransformInfoInterface_0())->view_0();
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\payment\gateways\SelectExistingValidationView::jclinit();

