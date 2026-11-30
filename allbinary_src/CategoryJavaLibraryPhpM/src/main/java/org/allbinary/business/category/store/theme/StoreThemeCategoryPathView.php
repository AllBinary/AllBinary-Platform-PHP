<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\store\theme;

class StoreThemeCategoryPathView extends \org\allbinary\business\category\CategoryView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public static $jci_StoreThemeCategoryPathView = false;

    public static function jclinit() {
        if (self::$jci_StoreThemeCategoryPathView) {
            return;
        }
        self::$jci_StoreThemeCategoryPathView = true;
    }

    public function initFields_StoreThemeCategoryPathView() {
        return $this;
    }
    public function jinit_StoreThemeCategoryPathView_1($categoryInterface) {
        $this->jinit_CategoryView_1($categoryInterface);
        $this->initFields_StoreThemeCategoryPathView();
        return $this;
    }
    public function toXmlNode_1($document) {
        $node = parent::toXmlNode_1($document);
        $storeThemeCategoryInterface = $this->getCategoryInterface_0();
        $themeArray = $storeThemeCategoryInterface->getThemes_0()->toArray_0();
        $size = \count($themeArray);
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $themeValidation = $themeArray[$i];
            $domNodeInterface = (new \org\allbinary\logic\visual\theme\ThemePropertiesView())->jinit_ThemePropertiesView_1($themeValidation);
            $node->appendChild_1($domNodeInterface->toXmlNode_1($document));
        }
        return $node;
    }
}

\org\allbinary\business\category\store\theme\StoreThemeCategoryPathView::jclinit();

