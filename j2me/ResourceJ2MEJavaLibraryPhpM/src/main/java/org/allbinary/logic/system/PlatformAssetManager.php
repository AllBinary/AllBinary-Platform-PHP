<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system;

class PlatformAssetManager extends \java\lang\Object_ {
    public static $jci_PlatformAssetManager = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PlatformAssetManager) {
            return;
        }
        self::$jci_PlatformAssetManager = true;
        self::$instance = (new \org\allbinary\logic\system\PlatformAssetManager())->jinit_PlatformAssetManager_0();
    }

    public function initFields_PlatformAssetManager() {
        return $this;
    }

    public function jinit_PlatformAssetManager_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformAssetManager();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getResourceAsStream_1($resource) {
        $resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
        $inputStream = $resourceUtil->getResourceAsStream_1($resource);
        return $inputStream;
    }
}

\org\allbinary\logic\system\PlatformAssetManager::jclinit();

