<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user;

class UserEntityFactory extends \java\lang\Object_ {
    public static $jci_UserEntityFactory = false;

    public static function jclinit() {
        if (self::$jci_UserEntityFactory) {
            return;
        }
        self::$jci_UserEntityFactory = true;
    }

    public function initFields_UserEntityFactory() {
        return $this;
    }
    public function jinit_UserEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_UserEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\user\UserEntity())->jinit_UserEntity_0();
        } catch (\Throwable $jxN71534) {
            $jcN71534 = \JR::caught($jxN71534);
            if (($jcN71534 instanceof \java\lang\Exception)) {
                $e = $jcN71534;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'UserEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71534;
            }
        }
    }
}

\org\allbinary\data\tables\user\UserEntityFactory::jclinit();

