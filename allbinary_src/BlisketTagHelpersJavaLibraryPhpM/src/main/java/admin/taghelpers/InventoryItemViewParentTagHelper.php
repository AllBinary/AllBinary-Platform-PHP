<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InventoryItemViewParentTagHelper extends \java\lang\Object_ {
    public static $jci_InventoryItemViewParentTagHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InventoryItemViewParentTagHelper) {
            return;
        }
        self::$jci_InventoryItemViewParentTagHelper = true;
        self::$instance = (new \admin\taghelpers\InventoryItemViewParentTagHelper())->jinit_InventoryItemViewParentTagHelper_0();
    }

    public function initFields_InventoryItemViewParentTagHelper() {
        return $this;
    }

    public function jinit_InventoryItemViewParentTagHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_InventoryItemViewParentTagHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInventoryItemView_1($inventoryTag) {
        if (($inventoryTag !== null)) {
            $this->checkForValidationViewHelper_1($inventoryTag->getHelper_0());
            $validationViewHelper = $inventoryTag->getHelper_0();
            $viewObject = $validationViewHelper->getViewObject_0();
            if (($viewObject->getTypeId_0() != \views\admin\inventory\InventoryItemView::$TYPE_ID)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Must have ');
                $stringBuffer->append_1('InventoryItemView and not: ');
                $stringBuffer->append_1(\JR::getClass($inventoryTag->getHelper_0())->getName_0());
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->toString_0()));
            }
            return $viewObject;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Must have parent tag.'));
        }
    }
    public function getDownloadableInventoryItemView_1($inventoryTag) {
        if (($inventoryTag !== null)) {
            $this->checkForValidationViewHelper_1($inventoryTag->getHelper_0());
            $validationViewHelper = $inventoryTag->getHelper_0();
            $viewObject = $validationViewHelper->getViewObject_0();
            if (($viewObject->getTypeId_0() != \views\admin\inventory\download\DownloadableInventoryItemView::$TYPE_ID)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Must have ');
                $stringBuffer->append_1('DownloadableInventoryItemView and not: ');
                $stringBuffer->append_1(\JR::getClass($inventoryTag->getHelper_0())->getName_0());
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->toString_0()));
            }
            return $viewObject;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Must have parent tag.'));
        }
    }
    public function getRequestMapInterface_1($inventoryTag) {
        if (($inventoryTag !== null)) {
            $this->checkForValidationViewHelper_1($inventoryTag->getHelper_0());
            $validationViewHelper = $inventoryTag->getHelper_0();
            $viewObject = $validationViewHelper->getViewObject_0();
            if ((($viewObject->getTypeId_0() != \views\admin\inventory\InventoryItemView::$TYPE_ID) && ($viewObject->getTypeId_0() != \views\admin\inventory\download\DownloadableInventoryItemView::$TYPE_ID))) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Must have ');
                $stringBuffer->append_1('specific TYPE_ID and not: ');
                $stringBuffer->append_1(\JR::getClass($inventoryTag->getHelper_0())->getName_0());
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->toString_0()));
            }
            return $viewObject;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Must have parent tag.'));
        }
    }
    public function checkForValidationViewHelper_1($helperObject) {
        if ((!(($helperObject instanceof \taghelpers\ValidationViewHelper)))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Must have ');
            $stringBuffer->append_1('ValidationViewHelper');
            $stringBuffer->append_1('and not: ');
            $stringBuffer->append_1(\JR::getClass($helperObject)->getName_0());
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->toString_0()));
        }
    }
}

\admin\taghelpers\InventoryItemViewParentTagHelper::jclinit();

