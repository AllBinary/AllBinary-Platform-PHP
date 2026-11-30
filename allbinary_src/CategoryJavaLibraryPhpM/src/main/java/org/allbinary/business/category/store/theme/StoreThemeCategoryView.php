<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\store\theme;

class StoreThemeCategoryView extends \org\allbinary\business\category\CategoryView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public static $jci_StoreThemeCategoryView = false;

    public static function jclinit() {
        if (self::$jci_StoreThemeCategoryView) {
            return;
        }
        self::$jci_StoreThemeCategoryView = true;
    }

    public function initFields_StoreThemeCategoryView() {
        return $this;
    }
    public function jinit_StoreThemeCategoryView_1($categoryInterface) {
        $this->jinit_CategoryView_1($categoryInterface);
        $this->initFields_StoreThemeCategoryView();
        return $this;
    }
    public function toXmlNode_1($document) {
        $node = parent::toXmlNode_1($document);
        $storeThemeCategoryInterface = $this->getCategoryInterface_0();
        $themeValidationArray = $storeThemeCategoryInterface->getThemes_0()->toArray_0();
        \java\util\Arrays::sort_2($themeValidationArray, (new \org\allbinary\business\category\store\theme\ThemeComparator())->jinit_ThemeComparator_0());
        $size = \count($themeValidationArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $themeValidation = $themeValidationArray[$index];
            $node->appendChild_1($themeValidation->toXmlNode_1($document));
        }
        return $node;
    }
}

\org\allbinary\business\category\store\theme\StoreThemeCategoryView::jclinit();

