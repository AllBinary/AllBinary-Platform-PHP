<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\properties\root;

class RootCategoryPropertiesAbstract extends \java\lang\Object_ implements \org\allbinary\business\category\properties\root\RootCategoryPropertiesInterface {
    public $category = null;
    public $fileName = null;
    public static $jci_RootCategoryPropertiesAbstract = false;

    public static function jclinit() {
        if (self::$jci_RootCategoryPropertiesAbstract) {
            return;
        }
        self::$jci_RootCategoryPropertiesAbstract = true;
    }

    public function initFields_RootCategoryPropertiesAbstract() {
        $this->category = \org\allbinary\business\category\CategoryData::getInstance_0()->ROOTCATEGORY;
        $this->fileName = ((\JR::s($this->category) . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP)) . \JR::s(\org\allbinary\business\category\CategoryData::getInstance_0()->UNCRYPTED_EXTENSION));
        return $this;
    }
    public function jinit_RootCategoryPropertiesAbstract_0() {
        $this->jinit_Object_0();
        $this->initFields_RootCategoryPropertiesAbstract();
        return $this;
    }
    public function getKey_0() {
        return $this->getValue_0();
    }
    public function getValue_0() {
        return $this->category;
    }
    public function setValue_1($value) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Value Allowed'));
    }
    public function setRootFilePath_1_AbPath($value) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setRootFilePath_1_String($value) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Value Allowed'));
    }
    public function getRootFilePath_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Value Allowed'));
    }
    public function isRealRoot_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No A Real Root'));
    }
    public function isRoot_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Root but not implemented'));
    }
    public function getWebAppPath_1($categoryHierarchyInterface) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Root'));
    }
    public function getPath_1($categoryHierarchyInterface) {
        return \org\allbinary\logic\io\path\AbPath::createAbPath_0();
    }
    public function getFileName_0() {
        return $this->fileName;
    }
    public function isValid_0() {
        return true;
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
    public function setRootFilePath_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->setRootFilePath_1_String($a1);
        }
        if (\JR::isA($a1, 'AbPath')) {
            return $this->setRootFilePath_1_AbPath($a1);
        }
        return $this->setRootFilePath_1_String($a1);
    }
}

\org\allbinary\business\category\properties\root\RootCategoryPropertiesAbstract::jclinit();

