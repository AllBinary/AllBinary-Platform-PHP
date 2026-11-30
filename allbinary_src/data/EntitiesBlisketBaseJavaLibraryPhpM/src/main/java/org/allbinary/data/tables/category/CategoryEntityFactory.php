<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\category;

class CategoryEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_CategoryEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CategoryEntityFactory) {
            return;
        }
        self::$jci_CategoryEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\category\CategoryEntityFactory())->jinit_CategoryEntityFactory_0();
    }

    public function initFields_CategoryEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_CategoryEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CategoryEntityFactory();
        return $this;
    }
    public function getCategoryEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\category\CategoryEntity())->jinit_CategoryEntity_0();
        } catch (\Throwable $jxN71125) {
            $jcN71125 = \JR::caught($jxN71125);
            if (($jcN71125 instanceof \java\lang\Exception)) {
                $e = $jcN71125;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getCategoryEntityInstance()', $e);
            }
            return null;
            } else {
                throw $jxN71125;
            }
        }
    }
}

\org\allbinary\data\tables\category\CategoryEntityFactory::jclinit();

