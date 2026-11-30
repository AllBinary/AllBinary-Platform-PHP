<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init\db;

class InitDbHelperFactory extends \java\lang\Object_ {
    public static $jci_InitDbHelperFactory = false;
    public static $CLASSNAME = 'org.allbinary.business.installer.InitDbCrypted';

    public static function jclinit() {
        if (self::$jci_InitDbHelperFactory) {
            return;
        }
        self::$jci_InitDbHelperFactory = true;
    }

    public function initFields_InitDbHelperFactory() {
        return $this;
    }
    public function jinit_InitDbHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InitDbHelperFactory();
        return $this;
    }
    public static function getInstance_2($abeClientInformation, $databaseConnectionInfoInterface) {
        $params = \JR::newArray(1, null);
        $classes = \JR::newArray(1, null);
        $classes[0] = \JR::classOf('\org\allbinary\business\init\db\DatabaseConnectionInfoInterface');
        $params[0] = $databaseConnectionInfoInterface;
        $anyType = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_4($abeClientInformation, self::$CLASSNAME, $classes, $params);
        return $anyType;
    }
    public static function getInstance_1($abeClientInformation) {
        $anyType = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_4($abeClientInformation, self::$CLASSNAME, null, null);
        return $anyType;
    }
}

\org\allbinary\business\init\db\InitDbHelperFactory::jclinit();

