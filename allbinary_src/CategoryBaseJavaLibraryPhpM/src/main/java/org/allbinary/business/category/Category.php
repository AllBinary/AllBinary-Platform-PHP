<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category;

class Category extends \java\lang\Object_ implements \org\allbinary\business\category\CategoryInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $categoryHierarchyInterface = null;
    public $categoryPropertiesInterface = null;
    public $childCategoryVector = null;
    public $typeVector = null;
    public $PROPERTIES = null;
    public $CATEGORY = null;
    public static $jci_Category = false;
    public static $NOT_ROOT = 'This is not the root so it has no file path.';

    public static function jclinit() {
        if (self::$jci_Category) {
            return;
        }
        self::$jci_Category = true;
    }

    public function initFields_Category() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->childCategoryVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->typeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->PROPERTIES = \JR::box('Integer', 1);
        $this->CATEGORY = \JR::box('Integer', 0);
        return $this;
    }
    public function jinit_Category_1($categoryPropertiesFactoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_Category();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, 'Category(CategoryPropertiesFactoryInterface)');
        }
        $this->categoryPropertiesInterface = $categoryPropertiesFactoryInterface->getInstance_0();
        $this->categoryHierarchyInterface = (new \org\allbinary\business\category\hierarchy\CategoryHierarchy())->jinit_CategoryHierarchy_2($this, $this);
        $this->log_0();
        return $this;
    }
    public function jinit_Category_2($categoryPropertiesFactoryInterface, $level) {
        $this->jinit_Object_0();
        $this->initFields_Category();
        $this->categoryPropertiesInterface = $categoryPropertiesFactoryInterface->getInstance_0();
        $this->categoryHierarchyInterface = (new \org\allbinary\business\category\hierarchy\CategoryHierarchy())->jinit_CategoryHierarchy_3($this, $this, $level);
        $this->log_0();
        return $this;
    }
    public function jinit_Category_3($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_Category();
        $this->categoryPropertiesInterface = $categoryPropertiesFactoryInterface->getInstance_0();
        $this->categoryHierarchyInterface = (new \org\allbinary\business\category\hierarchy\CategoryHierarchy())->jinit_CategoryHierarchy_2($rootCategoryInterface, $parentCategoryInterface);
        $this->log_0();
        return $this;
    }
    public function getKey_0() {
        return $this->categoryPropertiesInterface->getKey_0();
    }
    public function getRootFilePath_0() {
        $rootAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(self::$NOT_ROOT, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $categoryInterface = $this->categoryHierarchyInterface->getRoot_0();
        if ($categoryInterface->getProperties_0()->isRoot_0()) {
            $rootCategoryPropertiesInterface = $categoryInterface->getProperties_0();
            $rootAbPath = $rootCategoryPropertiesInterface->getRootFilePath_0();
        }
        return $rootAbPath;
    }
    public function getFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s($this->getRootFilePath_0()->toString_0()) . \JR::s(\JV::toString_0($this->getProperties_0()->getPath_1($this->getHierarchy_0())))), $this->getProperties_0()->getFileName_0());
    }
    public function getWebAppPath_0() {
        $categoryInterface = $this->categoryHierarchyInterface->getRoot_0();
        return $categoryInterface->getProperties_0()->getWebAppPath_0();
    }
    public function getPath_0() {
        return $this->categoryPropertiesInterface->getPath_1($this->categoryHierarchyInterface);
    }
    public function addChildProperty_1($categoryPropertiesInterface) {
        $this->typeVector->add_1($this->PROPERTIES);
        return $this->childCategoryVector->add_1($categoryPropertiesInterface);
    }
    public function addChild_1($categoryInterface) {
        $this->removeDuplicateChild_1($categoryInterface);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3('adding', $this, 'addChild');
        }
        $childCategoryHierarchyInterface = $categoryInterface->getHierarchy_0();
        $childCategoryHierarchyInterface->setParent_1($this);
        $childCategoryHierarchyInterface->setRoot_1($this->getHierarchy_0()->getRoot_0());
        $categoryInterface->setHierarchy_1($childCategoryHierarchyInterface);
        $this->typeVector->add_1($this->CATEGORY);
        return $this->childCategoryVector->add_1($categoryInterface);
    }
    public function getChildNodes_0() {
        return $this->childCategoryVector;
    }
    public function removeChild_1($categoryInterface) {
        $removalVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $bool_return = false;
        $size = $this->childCategoryVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if ((\JR::same($this->CATEGORY, $this->typeVector->get_1($index)))) {
                $anyType = $this->childCategoryVector->get_1($index);
                $currentCategoryInterface = $anyType;
                if ((\JS::compareTo_1($currentCategoryInterface->getProperties_0()->getValue_0(), $categoryInterface->getProperties_0()->getValue_0()) == 0)) {
                    $removalVector->add_1($currentCategoryInterface);
                    $bool_return = true;
                }
            }
        }
        $this->removal_1($removalVector);
        return $bool_return;
    }
    public function removal_1($removalVector) {
        $removalSize = $removalVector->size_0();
        $index = 0;
        for (; ($index < $removalSize); $index = \JR::i32($index + 1)) {
            $anyType = $removalVector->get_1($index);
            $objectIndex = $this->childCategoryVector->indexOf_1($anyType);
            $this->typeVector->remove_1($objectIndex);
            $this->childCategoryVector->remove_1($objectIndex);
        }
    }
    public function removeDuplicateChild_1($categoryInterface) {
        $removalVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $bool_return = false;
        $size = $this->childCategoryVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $this->childCategoryVector->get_1($index);
            if ((\JR::same($this->PROPERTIES, $this->typeVector->get_1($index)))) {
                $categoryPropertiesInterface = $anyType;
                if ((\JS::compareTo_1($categoryInterface->getProperties_0()->getValue_0(), $categoryPropertiesInterface->getValue_0()) == 0)) {
                    $removalVector->add_1($categoryPropertiesInterface);
                    $bool_return = true;
                    break;
                }
            } else if ((\JR::same($this->CATEGORY, $this->typeVector->get_1($index)))) {
                $existingCategoryInterface = $anyType;
                $categoryPropertiesInterface = $existingCategoryInterface->getProperties_0();
                if ((\JS::compareTo_1($categoryInterface->getProperties_0()->getValue_0(), $categoryPropertiesInterface->getValue_0()) == 0)) {
                    $removalVector->add_1($existingCategoryInterface);
                    $bool_return = true;
                    break;
                }
            }
        }
        $this->removal_1($removalVector);
        return $bool_return;
    }
    public function isLeaf_0() {
        if (($this->childCategoryVector === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Category Error'));
        }
        if (($this->childCategoryVector->size_0() == 0)) {
            return true;
        } else {
            return false;
        }
    }
    public function getProperties_0() {
        return $this->categoryPropertiesInterface;
    }
    public function setProperties_1($categoryPropertiesInterface) {
        $this->categoryPropertiesInterface = $categoryPropertiesInterface;
    }
    public function getHierarchy_0() {
        return $this->categoryHierarchyInterface;
    }
    public function setHierarchy_1($categoryHierarchyInterface) {
        $this->categoryHierarchyInterface = $categoryHierarchyInterface;
    }
    public function isValid_0() {
        if ((!\JV::booleanValue_0($this->categoryPropertiesInterface->isValid_0()))) {
            return false;
        }
        $size = $this->childCategoryVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $this->childCategoryVector->get_1($index);
            if ((\JR::same($this->PROPERTIES, $this->typeVector->get_1($index)))) {
                $categoryPropertiesInterface = $anyType;
                if ((!\JV::booleanValue_0($categoryPropertiesInterface->isValid_0()))) {
                    return false;
                }
            } else if ((\JR::same($this->CATEGORY, $this->typeVector->get_1($index)))) {
                $categoryInterface = $anyType;
                if ((!\JV::booleanValue_0($categoryInterface->isValid_0()))) {
                    return false;
                }
            }
        }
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
    public function toHashMap_0() {
        $categoryHashMap = $this->categoryPropertiesInterface->toHashMap_0();
        return $categoryHashMap;
    }
    public function toVector_0() {
        $categoryVector = $this->categoryPropertiesInterface->toVector_0();
        $categoryVector->add_1($this->childCategoryVector);
        return $categoryVector;
    }
    public function log_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Category Name: ');
            $stringBuffer->append_1($this->categoryPropertiesInterface->getValue_0());
            $stringBuffer->append_1("\nPath = ");
            $stringBuffer->append_1($this->getPath_0()->toString_0());
            $stringBuffer->append_1("\nFile Path: ");
            $stringBuffer->append_1($this->getFilePath_0()->toString_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'log()');
        }
    }
}

\org\allbinary\business\category\Category::jclinit();

