<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class DownloadItemsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_DownloadItemsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.DownloadItemsRequestHelper';
    public static $FACTORYNAME = 'DownloadItemsRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_DownloadItemsRequestHelperFactory) {
            return;
        }
        self::$jci_DownloadItemsRequestHelperFactory = true;
    }

    public function initFields_DownloadItemsRequestHelperFactory() {
        return $this;
    }
    public function jinit_DownloadItemsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DownloadItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\DownloadItemsRequestHelperFactory::jclinit();

