<?php
// Generated Code Do Not Modify
namespace views\admin\inventory;

class DeleteFileValidationView extends \views\admin\inventory\InventoryItemView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $id = null;
    public static $jci_DeleteFileValidationView = false;

    public static function jclinit() {
        if (self::$jci_DeleteFileValidationView) {
            return;
        }
        self::$jci_DeleteFileValidationView = true;
    }

    public function initFields_DeleteFileValidationView() {
        return $this;
    }
    public function jinit_DeleteFileValidationView_1($transformInfoInterface) {
        $this->jinit_InventoryItemView_2($transformInfoInterface, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->initFields_DeleteFileValidationView();
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $hashMap = (new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($this->request)->toHashMap_0();
        if (($hashMap === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Request Params Found'));
        }
        $this->id = $hashMap->get_1($this->basicItemData->ID);
    }
    public function isValid_0() {
        try {
            if ((($this->id === null) || (!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($this->id)))) {
                return false;
            }
            $this->itemInterface = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0()->getItem_1($this->id);
            if (($this->itemInterface === null)) {
                return false;
            }
            return true;
        } catch (\Throwable $jxN71041) {
            $jcN71041 = \JR::caught($jxN71041);
            if (($jcN71041 instanceof \java\lang\Exception)) {
                $e = $jcN71041;
            return false;
            } else {
                throw $jxN71041;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((($this->id === null) || (!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($this->id)))) {
                $stringBuffer->append_1('Id is not valid.<br />');
            }
            if ((\org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0()->getItem_1($this->id) === null)) {
                $stringBuffer->append_1('Item does not exist.<br />');
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71457) {
            $jcN71457 = \JR::caught($jxN71457);
            if (($jcN71457 instanceof \java\lang\Exception)) {
                $e = $jcN71457;
            return 'Unkown Validation Error.<br />';
            } else {
                throw $jxN71457;
            }
        }
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\inventory\DeleteFileValidationView::jclinit();

