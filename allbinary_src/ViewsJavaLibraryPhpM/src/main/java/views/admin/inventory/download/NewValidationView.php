<?php
// Generated Code Do Not Modify
namespace views\admin\inventory\download;

class NewValidationView extends \views\admin\inventory\download\DownloadableInventoryItemView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_NewValidationView = false;

    public static function jclinit() {
        if (self::$jci_NewValidationView) {
            return;
        }
        self::$jci_NewValidationView = true;
    }

    public function initFields_NewValidationView() {
        return $this;
    }
    public function jinit_NewValidationView_1($transformInfoInterface) {
        $this->jinit_DownloadableInventoryItemView_2($transformInfoInterface, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->initFields_NewValidationView();
        $this->itemInterface = (new \org\allbinary\business\user\commerce\inventory\item\BasicItem())->jinit_BasicItem_0();
        $this->downloadableItem = (new \org\allbinary\business\user\commerce\inventory\item\download\DownloadableItem())->jinit_DownloadableItem_1($this->itemInterface->getId_0());
        return $this;
    }
    public function isValid_0() {
        try {
            return true;
        } catch (\Throwable $jxN70556) {
            $jcN70556 = \JR::caught($jxN70556);
            if (($jcN70556 instanceof \java\lang\Exception)) {
                $e = $jcN70556;
            return false;
            } else {
                throw $jxN70556;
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
        return 'Error Creating New Downloadable Item';
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\inventory\download\NewValidationView::jclinit();

