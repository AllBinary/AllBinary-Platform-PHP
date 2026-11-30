<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\properties;

class CategoryPropertiesFactory extends \java\lang\Object_ implements \org\allbinary\business\category\properties\CategoryPropertiesFactoryInterface {
    public $logUtil = null;
    public $categoryPropertiesInterface = null;
    public static $jci_CategoryPropertiesFactory = false;

    public static function jclinit() {
        if (self::$jci_CategoryPropertiesFactory) {
            return;
        }
        self::$jci_CategoryPropertiesFactory = true;
    }

    public function initFields_CategoryPropertiesFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryPropertiesFactory_1_String($name) {
        $this->jinit_Object_0();
        $this->initFields_CategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\CategoryProperties())->jinit_CategoryProperties_1($name);
        return $this;
    }
    public function jinit_CategoryPropertiesFactory_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_CategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\CategoryProperties())->jinit_CategoryProperties_1($node);
        return $this;
    }
    public function jinit_CategoryPropertiesFactory_1_HashMap($categoryPropertiesHashMap) {
        $this->jinit_Object_0();
        $this->initFields_CategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\CategoryProperties())->jinit_CategoryProperties_1($categoryPropertiesHashMap);
        return $this;
    }
    public function getInstance_0() {
        try {
            return $this->categoryPropertiesInterface;
        } catch (\Throwable $jxN69599) {
            $jcN69599 = \JR::caught($jxN69599);
            if (($jcN69599 instanceof \java\lang\Exception)) {
                $e = $jcN69599;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69599;
            }
        }
    }
    public function jinit_CategoryPropertiesFactory_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_CategoryPropertiesFactory_1_String($a1);
        }
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_CategoryPropertiesFactory_1_Node($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_CategoryPropertiesFactory_1_HashMap($a1);
        }
        return $this->jinit_CategoryPropertiesFactory_1_String($a1);
    }
}

\org\allbinary\business\category\properties\CategoryPropertiesFactory::jclinit();

