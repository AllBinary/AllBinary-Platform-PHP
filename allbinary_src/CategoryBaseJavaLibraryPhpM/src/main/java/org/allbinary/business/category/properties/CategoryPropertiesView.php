<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\properties;

class CategoryPropertiesView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $categoryPropertiesInterface = null;
    public static $jci_CategoryPropertiesView = false;

    public static function jclinit() {
        if (self::$jci_CategoryPropertiesView) {
            return;
        }
        self::$jci_CategoryPropertiesView = true;
    }

    public function initFields_CategoryPropertiesView() {
        return $this;
    }
    public function jinit_CategoryPropertiesView_1($categoryPropertiesInterface) {
        $this->jinit_Object_0();
        $this->initFields_CategoryPropertiesView();
        $this->categoryPropertiesInterface = $categoryPropertiesInterface;
        return $this;
    }
    public function toXmlNode_1($document) {
        $categoryNode = $document->createElement_1(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME);
        $newCategoryNode = $categoryNode;
        $newCategoryNode->setAttribute_2(\org\allbinary\business\category\CategoryData::getInstance_0()->LABEL, $this->categoryPropertiesInterface->getValue_0());
        return $categoryNode;
    }
}

\org\allbinary\business\category\properties\CategoryPropertiesView::jclinit();

