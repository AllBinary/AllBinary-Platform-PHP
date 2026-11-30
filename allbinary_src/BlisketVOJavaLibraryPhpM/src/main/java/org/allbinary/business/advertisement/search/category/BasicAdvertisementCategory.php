<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\search\category;

class BasicAdvertisementCategory extends \java\lang\Object_ implements \org\allbinary\business\advertisement\search\category\AdvertisementCategoryInterface {
    public $categoryId = null;
    public static $jci_BasicAdvertisementCategory = false;

    public static function jclinit() {
        if (self::$jci_BasicAdvertisementCategory) {
            return;
        }
        self::$jci_BasicAdvertisementCategory = true;
    }

    public function initFields_BasicAdvertisementCategory() {
        return $this;
    }
    public function jinit_BasicAdvertisementCategory_1($categoryId) {
        $this->jinit_Object_0();
        $this->initFields_BasicAdvertisementCategory();
        $this->categoryId = $categoryId;
        return $this;
    }
    public function toString_0() {
        return $this->categoryId;
    }
}

\org\allbinary\business\advertisement\search\category\BasicAdvertisementCategory::jclinit();

