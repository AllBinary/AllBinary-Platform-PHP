<?php
// Generated Code Do Not Modify
namespace views\admin\payment\gateway;

class GatewayValidationView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_GatewayValidationView = false;

    public static function jclinit() {
        if (self::$jci_GatewayValidationView) {
            return;
        }
        self::$jci_GatewayValidationView = true;
    }

    public function initFields_GatewayValidationView() {
        return $this;
    }
    public function jinit_GatewayValidationView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_GatewayValidationView();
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
        return (new \views\admin\payment\gateway\GatewayView())->jinit_GatewayView_1($this->getTransformInfoInterface_0())->view_0();
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\payment\gateway\GatewayValidationView::jclinit();

