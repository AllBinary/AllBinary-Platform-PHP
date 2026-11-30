<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\store\theme;

class StoreThemeCategoryPathValidationView extends \org\allbinary\business\category\store\theme\StoreThemeCategoryPathView implements \org\allbinary\logic\control\validate\ValidationInterface {
    public static $jci_StoreThemeCategoryPathValidationView = false;

    public static function jclinit() {
        if (self::$jci_StoreThemeCategoryPathValidationView) {
            return;
        }
        self::$jci_StoreThemeCategoryPathValidationView = true;
    }

    public function initFields_StoreThemeCategoryPathValidationView() {
        return $this;
    }
    public function jinit_StoreThemeCategoryPathValidationView_1($categoryInterface) {
        $this->jinit_StoreThemeCategoryPathView_1($categoryInterface);
        $this->initFields_StoreThemeCategoryPathValidationView();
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
        return 'Error';
    }
}

\org\allbinary\business\category\store\theme\StoreThemeCategoryPathValidationView::jclinit();

