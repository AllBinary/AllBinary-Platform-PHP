<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class DownloadItemsHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_DownloadItemsHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.DownloadItemsHelper';
    public static $FACTORYNAME = 'DownloadItemsHelperFactory';

    public static function jclinit() {
        if (self::$jci_DownloadItemsHelperFactory) {
            return;
        }
        self::$jci_DownloadItemsHelperFactory = true;
    }

    public function initFields_DownloadItemsHelperFactory() {
        return $this;
    }
    public function jinit_DownloadItemsHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DownloadItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\DownloadItemsHelperFactory::jclinit();

