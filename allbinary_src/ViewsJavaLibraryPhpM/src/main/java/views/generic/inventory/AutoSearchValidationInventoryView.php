<?php
// Generated Code Do Not Modify
namespace views\generic\inventory;

class AutoSearchValidationInventoryView extends \views\generic\inventory\InventorySearch {
    public static $jci_AutoSearchValidationInventoryView = false;

    public static function jclinit() {
        if (self::$jci_AutoSearchValidationInventoryView) {
            return;
        }
        self::$jci_AutoSearchValidationInventoryView = true;
    }

    public function initFields_AutoSearchValidationInventoryView() {
        return $this;
    }
    public function jinit_AutoSearchValidationInventoryView_1($searchRequest) {
        $this->jinit_InventorySearch_1($searchRequest);
        $this->initFields_AutoSearchValidationInventoryView();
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
        return null;
    }
}

\views\generic\inventory\AutoSearchValidationInventoryView::jclinit();

