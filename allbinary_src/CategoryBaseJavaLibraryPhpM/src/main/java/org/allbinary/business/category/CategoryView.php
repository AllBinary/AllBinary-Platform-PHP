<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category;

class CategoryView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $categoryInterface = null;
    public static $jci_CategoryView = false;

    public static function jclinit() {
        if (self::$jci_CategoryView) {
            return;
        }
        self::$jci_CategoryView = true;
    }

    public function initFields_CategoryView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryView_1($categoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_CategoryView();
        $this->categoryInterface = $categoryInterface;
        return $this;
    }
    public function getCategoryInterface_0() {
        return $this->categoryInterface;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME);
        $childCategoryVector = $this->categoryInterface->getChildNodes_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3(('Number Of Children: ' . ($childCategoryVector->size_0())), $this, 'toXmlNode');
        }
        $size = $childCategoryVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $anyType = $childCategoryVector->get_1($i);
            $categoryPropertiesInterface = null;
            if (\org\allbinary\logic\java\anyType\InterfaceUtil::isImplemented_2('CategoryPropertiesInterface', $anyType)) {
                $categoryPropertiesInterface = $anyType;
            } else if (\org\allbinary\logic\java\anyType\InterfaceUtil::isImplemented_2('CategoryInterface', $anyType)) {
                $categoryInterface = $anyType;
                $categoryPropertiesInterface = $categoryInterface->getProperties_0();
            } else {
                $isImpl = \org\allbinary\logic\java\anyType\InterfaceUtil::viewAll_2(\JR::getClass($anyType), \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((("CategoryView found unknown object.\n" . 'Show Testing:') . \JR::s($isImpl))));
            }
            $childCategoryNode = (new \org\allbinary\business\category\properties\CategoryPropertiesView())->jinit_CategoryPropertiesView_1($categoryPropertiesInterface)->toXmlNode_1($document);
            $node->appendChild_1($childCategoryNode);
        }
        return $node;
    }
}

\org\allbinary\business\category\CategoryView::jclinit();

