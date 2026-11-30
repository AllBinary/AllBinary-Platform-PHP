<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\configuration;

class UserConfigurationInterfaceFactory extends \java\lang\Object_ {
    public static $jci_UserConfigurationInterfaceFactory = false;
    public static $configurationName = 'DefaultUserConfiguration';

    public static function jclinit() {
        if (self::$jci_UserConfigurationInterfaceFactory) {
            return;
        }
        self::$jci_UserConfigurationInterfaceFactory = true;
    }

    public function initFields_UserConfigurationInterfaceFactory() {
        return $this;
    }
    public function jinit_UserConfigurationInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_UserConfigurationInterfaceFactory();
        return $this;
    }
    public static function getInstance_1_Document($document) {
        $configurationNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\user\modules\configuration\UserConfigurationData::$NAME, $document->getChildNodes_0());
        return (new \org\allbinary\business\user\modules\configuration\UserConfigurationView())->jinit_UserConfigurationView_1($configurationNode)->getUserConfigurationInterface_0();
    }
    public static function getInstance_1_UserRole($userRole) {
        $abPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->USERCONFIGURATIONPATH)), (((\JR::s(self::$configurationName) . \JR::s($userRole->toString_0())) . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP)) . \JR::s(\org\allbinary\business\user\modules\configuration\UserConfigurationData::$UNCRYPTED_EXTENSION)));
        $documentString = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\business\user\modules\configuration\UserConfigurationData::$UNCRYPTED_EXTENSION, \org\allbinary\business\user\modules\configuration\UserConfigurationData::$ENCRYPTED_EXTENSION)->get_1($abPath);
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($documentString);
        return \org\allbinary\business\user\modules\configuration\UserConfigurationInterfaceFactory::getInstance_1($document);
    }
    public static function getInstance_0() {
        return (new \org\allbinary\business\user\modules\configuration\UserConfiguration())->jinit_UserConfiguration_0();
    }
    public static function getInstance_1($a1) {
        if (\JR::isA($a1, 'Document')) {
            return self::getInstance_1_Document($a1);
        }
        if (\JR::isA($a1, 'UserRole')) {
            return self::getInstance_1_UserRole($a1);
        }
        return self::getInstance_1_Document($a1);
    }
}

\org\allbinary\business\user\modules\configuration\UserConfigurationInterfaceFactory::jclinit();

