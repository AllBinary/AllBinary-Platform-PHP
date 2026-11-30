<?php
// Generated Code Do Not Modify
namespace views\admin\inventory;

class EditValidationView extends \views\admin\inventory\InventoryItemView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $id = null;
    public static $jci_EditValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditValidationView) {
            return;
        }
        self::$jci_EditValidationView = true;
    }

    public function initFields_EditValidationView() {
        return $this;
    }
    public function jinit_EditValidationView_1($transformInfoInterface) {
        $this->jinit_InventoryItemView_2($transformInfoInterface, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->initFields_EditValidationView();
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
        if ((($this->id === null) || (!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($this->id)))) {
            return false;
        }
        $this->itemInterface = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0()->getItem_1($this->id);
        if (($this->itemInterface === null)) {
            return false;
        }
        $downloadable = \java\lang\Integer::parseInt_1($this->itemInterface->getDownloads_0());
        if (($downloadable != 0)) {
            $downloadItemsEntity = \org\allbinary\data\tables\user\commerce\inventory\item\downloads\DownloadItemsEntityFactory::getInstance_0()->getDownloadItemsEntityInstance_0();
            $this->downloadableItemVector = $downloadItemsEntity->getForItem_1($this->itemInterface->getId_0());
        }
        return true;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        if ((($this->id === null) || (!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($this->id)))) {
            $stringBuffer->append_1('Id is not valid.<br />');
        }
        if ((\org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0()->getItem_1($this->id) === null)) {
            $stringBuffer->append_1('Item does not exist.<br />');
        }
        return $stringBuffer->toString_0();
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\inventory\EditValidationView::jclinit();

