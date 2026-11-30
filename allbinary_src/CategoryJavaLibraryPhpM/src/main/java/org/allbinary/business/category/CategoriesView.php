<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category;

class CategoriesView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $categoryInterface = null;
    public static $jci_CategoriesView = false;

    public static function jclinit() {
        if (self::$jci_CategoriesView) {
            return;
        }
        self::$jci_CategoriesView = true;
    }

    public function initFields_CategoriesView() {
        return $this;
    }
    public function jinit_CategoriesView_1($categoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_CategoriesView();
        $this->categoryInterface = $categoryInterface;
        return $this;
    }
    public function toXmlNode_1($document) {
        $node = (new \org\allbinary\business\category\CategoryView())->jinit_CategoryView_1($this->categoryInterface)->toXmlNode_1($document);
        $childArray = $this->categoryInterface->getChildNodes_0()->toArray_0();
        $size = \count($childArray);
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $childCategoryInterface = $childArray[$i];
            $childCategoryNode = (new \org\allbinary\business\category\CategoriesView())->jinit_CategoriesView_1($childCategoryInterface)->toXmlNode_1($document);
            $node->appendChild_1($childCategoryNode);
        }
        return $node;
    }
}

\org\allbinary\business\category\CategoriesView::jclinit();

