<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category;

class CategoryAbstractFactory extends \java\lang\Object_ implements \org\allbinary\business\category\CategoryFactoryInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_CategoryAbstractFactory = false;

    public static function jclinit() {
        if (self::$jci_CategoryAbstractFactory) {
            return;
        }
        self::$jci_CategoryAbstractFactory = true;
    }

    public function initFields_CategoryAbstractFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_CategoryAbstractFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CategoryAbstractFactory();
        return $this;
    }
    public function getRootInstance_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getRootInstance_1($categoryAbPath) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getRootInstanceFromNode_1($node) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getInstance_1_String($categoryName) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'getInstance(String)');
            }
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryName);
            return (new \org\allbinary\business\category\Category())->jinit_Category_1($categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN71588) {
            $jcN71588 = \JR::caught($jxN71588);
            if (($jcN71588 instanceof \java\lang\Exception)) {
                $e = $jcN71588;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(String, int)', $e);
            }
            return null;
            } else {
                throw $jxN71588;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_String($rootCategoryInterface, $parentCategoryInterface, $categoryName) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'getInstance(CategoryInterface, CategoryInterface, String)');
            }
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryName);
            return (new \org\allbinary\business\category\Category())->jinit_Category_3($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN72029) {
            $jcN72029 = \JR::caught($jxN72029);
            if (($jcN72029 instanceof \java\lang\Exception)) {
                $e = $jcN72029;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface , String, int)', $e);
            }
            return null;
            } else {
                throw $jxN72029;
            }
        }
    }
    public function getInstance_1_Node($node) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'getInstance(Node)');
            }
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($node);
            return (new \org\allbinary\business\category\Category())->jinit_Category_1($categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN72520) {
            $jcN72520 = \JR::caught($jxN72520);
            if (($jcN72520 instanceof \java\lang\Exception)) {
                $e = $jcN72520;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(Node, int)', $e);
            }
            return null;
            } else {
                throw $jxN72520;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_Node($rootCategoryInterface, $parentCategoryInterface, $node) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'getInstance(CategoryInterface, CategoryInterface, Node)');
            }
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($node);
            return (new \org\allbinary\business\category\Category())->jinit_Category_3($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN72957) {
            $jcN72957 = \JR::caught($jxN72957);
            if (($jcN72957 instanceof \java\lang\Exception)) {
                $e = $jcN72957;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface, Node, int)', $e);
            }
            return null;
            } else {
                throw $jxN72957;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_HashMap($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesHashMap) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'getInstance(CategoryInterface, CategoryInterface, HashMap)');
            }
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPropertiesHashMap);
            return (new \org\allbinary\business\category\Category())->jinit_Category_3($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN73445) {
            $jcN73445 = \JR::caught($jxN73445);
            if (($jcN73445 instanceof \java\lang\Exception)) {
                $e = $jcN73445;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface, HashMap)', $e);
            }
            return null;
            } else {
                throw $jxN73445;
            }
        }
    }
    public function getInstance_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->getInstance_1_String($a1);
        }
        if (\JR::isA($a1, 'Node')) {
            return $this->getInstance_1_Node($a1);
        }
        return $this->getInstance_1_String($a1);
    }
    public function getInstance_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'CategoryInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isStr($a3)) {
            return $this->getInstance_3_CategoryInterface_CategoryInterface_String($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'CategoryInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isA($a3, 'Node')) {
            return $this->getInstance_3_CategoryInterface_CategoryInterface_Node($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'CategoryInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isA($a3, 'HashMap')) {
            return $this->getInstance_3_CategoryInterface_CategoryInterface_HashMap($a1, $a2, $a3);
        }
        return $this->getInstance_3_CategoryInterface_CategoryInterface_String($a1, $a2, $a3);
    }
}

\org\allbinary\business\category\CategoryAbstractFactory::jclinit();

