<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\properties;

class CategoryProperties extends \java\lang\Object_ implements \org\allbinary\business\category\properties\CategoryPropertiesInterface {
    public $logUtil = null;
    public $category = null;
    public static $jci_CategoryProperties = false;
    public static $MAXDEPTH = 100;

    public static function jclinit() {
        if (self::$jci_CategoryProperties) {
            return;
        }
        self::$jci_CategoryProperties = true;
    }

    public function initFields_CategoryProperties() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryProperties_1_String($name) {
        $this->jinit_Object_0();
        $this->initFields_CategoryProperties();
        $this->category = $name;
        return $this;
    }
    public function jinit_CategoryProperties_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_CategoryProperties();
        $this->category = \org\allbinary\business\category\CategoryUtil::getNameFromNode_1($node);
        return $this;
    }
    public function jinit_CategoryProperties_1_HashMap($categoryPropertiesHashMap) {
        $this->jinit_Object_0();
        $this->initFields_CategoryProperties();
        $this->category = \JR::newString($categoryPropertiesHashMap->get_1(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME));
        return $this;
    }
    public function isRealRoot_0() {
        return false;
    }
    public function isRoot_0() {
        return false;
    }
    public function getKey_0() {
        return $this->getValue_0();
    }
    public function getValue_0() {
        return $this->category;
    }
    public function getPath_1($categoryHierarchyInterface) {
        $abPathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $pathStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $nextParentCategoryInterface = $categoryHierarchyInterface->getParent_0();
        if ((!\JR::same($this, $nextParentCategoryInterface->getProperties_0()))) {
            $depthIndex = 0;
            while (($nextParentCategoryInterface !== null)) {
                if ($nextParentCategoryInterface->getProperties_0()->isRealRoot_0()) {
                    break;
                }
                if ($nextParentCategoryInterface->getProperties_0()->isRoot_0()) {
                    $list->addAt_2(0, \JV::toString_0($nextParentCategoryInterface->getPath_0()));
                } else {
                    $pathStringBuffer->delete_2(0, $pathStringBuffer->length_0());
                    $list->addAt_2(0, $pathStringBuffer->append_1($abPathData->SEPARATOR)->append_1($nextParentCategoryInterface->getProperties_0()->getValue_0())->toString_0());
                }
                if ((\JR::same($nextParentCategoryInterface, $nextParentCategoryInterface->getHierarchy_0()->getParent_0()))) {
                    break;
                }
                $nextParentCategoryInterface = $nextParentCategoryInterface->getHierarchy_0()->getParent_0();
                $depthIndex = \JR::i32($depthIndex + 1);
                if (($depthIndex > self::$MAXDEPTH)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Probably Major Error'));
                }
            }
        }
        $pathStringBuffer->delete_2(0, $pathStringBuffer->length_0());
        $pathStringBuffer->append_1($abPathData->SEPARATOR)->append_1($this->getValue_0());
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $pathStringBuffer->append_1($list->get_1($index));
        }
        $pathStringBuffer->append_1($abPathData->SEPARATOR);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3(('path = ' . \JR::s($pathStringBuffer->toString_0())), $this, 'getPath');
        }
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($pathStringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function getFileName_0() {
        return ((\JR::str($this->getValue_0()) . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP)) . \JR::s(\org\allbinary\business\category\CategoryData::getInstance_0()->UNCRYPTED_EXTENSION));
    }
    public function getWebAppPath_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Root'));
    }
    public function setValue_1($value) {
        $this->category = $value;
    }
    public function isValid_0() {
        $returnBoolean = false;
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->category, 1, \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING)) {
            $returnBoolean = true;
        }
        return $returnBoolean;
    }
    public function toHashMap_0() {
        $categoryHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $categoryHashMap->put_2(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME, $this->category);
        return $categoryHashMap;
    }
    public function toVector_0() {
        $categoryVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $categoryVector->add_1($this->category);
        return $categoryVector;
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
    public function jinit_CategoryProperties_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_CategoryProperties_1_String($a1);
        }
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_CategoryProperties_1_Node($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_CategoryProperties_1_HashMap($a1);
        }
        return $this->jinit_CategoryProperties_1_String($a1);
    }
}

\org\allbinary\business\category\properties\CategoryProperties::jclinit();

