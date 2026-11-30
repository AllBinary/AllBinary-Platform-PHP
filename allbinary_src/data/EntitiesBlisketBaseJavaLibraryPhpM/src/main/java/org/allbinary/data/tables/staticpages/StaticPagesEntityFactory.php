<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\staticpages;

class StaticPagesEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_StaticPagesEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StaticPagesEntityFactory) {
            return;
        }
        self::$jci_StaticPagesEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\staticpages\StaticPagesEntityFactory())->jinit_StaticPagesEntityFactory_0();
    }

    public function initFields_StaticPagesEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StaticPagesEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StaticPagesEntityFactory();
        return $this;
    }
    public function getStaticPagesEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\staticpages\StaticPagesEntity())->jinit_StaticPagesEntity_0();
        } catch (\Throwable $jxN71297) {
            $jcN71297 = \JR::caught($jxN71297);
            if (($jcN71297 instanceof \java\lang\Exception)) {
                $e = $jcN71297;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71297;
            }
        }
    }
}

\org\allbinary\data\tables\staticpages\StaticPagesEntityFactory::jclinit();

