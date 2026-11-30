<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\store\theme;

class StoreThemeCategoryValidationView extends \org\allbinary\business\category\store\theme\StoreThemeCategoryView implements \org\allbinary\logic\control\validate\ValidationInterface {
    public static $jci_StoreThemeCategoryValidationView = false;

    public static function jclinit() {
        if (self::$jci_StoreThemeCategoryValidationView) {
            return;
        }
        self::$jci_StoreThemeCategoryValidationView = true;
    }

    public function initFields_StoreThemeCategoryValidationView() {
        return $this;
    }
    public function jinit_StoreThemeCategoryValidationView_1($categoryInterface) {
        $this->jinit_StoreThemeCategoryView_1($categoryInterface);
        $this->initFields_StoreThemeCategoryValidationView();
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

\org\allbinary\business\category\store\theme\StoreThemeCategoryValidationView::jclinit();

