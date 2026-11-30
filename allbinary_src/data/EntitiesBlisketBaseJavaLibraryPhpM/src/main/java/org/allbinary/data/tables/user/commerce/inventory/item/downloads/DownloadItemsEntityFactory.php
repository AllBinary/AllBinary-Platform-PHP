<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\item\downloads;

class DownloadItemsEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_DownloadItemsEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DownloadItemsEntityFactory) {
            return;
        }
        self::$jci_DownloadItemsEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\commerce\inventory\item\downloads\DownloadItemsEntityFactory())->jinit_DownloadItemsEntityFactory_0();
    }

    public function initFields_DownloadItemsEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_DownloadItemsEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DownloadItemsEntityFactory();
        return $this;
    }
    public function getDownloadItemsEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\user\commerce\inventory\item\downloads\DownloadItemsEntity())->jinit_DownloadItemsEntity_0();
        } catch (\Throwable $jxN71317) {
            $jcN71317 = \JR::caught($jxN71317);
            if (($jcN71317 instanceof \java\lang\Exception)) {
                $e = $jcN71317;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71317;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\inventory\item\downloads\DownloadItemsEntityFactory::jclinit();

