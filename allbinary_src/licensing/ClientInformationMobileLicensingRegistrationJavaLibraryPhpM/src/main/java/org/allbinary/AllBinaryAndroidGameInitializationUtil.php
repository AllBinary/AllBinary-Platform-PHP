<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class AllBinaryAndroidGameInitializationUtil extends \java\lang\Object_ {
    public static $jci_AllBinaryAndroidGameInitializationUtil = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryAndroidGameInitializationUtil) {
            return;
        }
        self::$jci_AllBinaryAndroidGameInitializationUtil = true;
    }

    public function initFields_AllBinaryAndroidGameInitializationUtil() {
        return $this;
    }

    public function jinit_AllBinaryAndroidGameInitializationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryAndroidGameInitializationUtil();
        return $this;
    }
    public static function init_0() {
        $resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
        $androidResources = \org\allbinary\AndroidResources::getInstance_0();
        $licenseInitInfoUtil = \org\allbinary\business\init\LicenseInitInfoUtil::getInstance_0();
        $resourceUtil->addResource_2($licenseInitInfoUtil->INITFILENAME, \java\lang\Integer::valueOf_1($androidResources->raw->licenseinitdata));
        $resourceUtil->addResource_2(\org\allbinary\logic\system\security\licensing\PartnerIdentifierFileUtil::getInstance_0()->FILE_NAME, \java\lang\Integer::valueOf_1($androidResources->raw->partner));
        $resourceUtil->addResource_2($licenseInitInfoUtil->ABOUT, \java\lang\Integer::valueOf_1($androidResources->raw->about));
    }
}

\org\allbinary\AllBinaryAndroidGameInitializationUtil::jclinit();

