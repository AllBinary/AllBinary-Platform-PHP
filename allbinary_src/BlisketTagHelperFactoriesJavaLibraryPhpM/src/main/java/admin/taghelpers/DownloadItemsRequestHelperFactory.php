<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class DownloadItemsRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_DownloadItemsRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_DownloadItemsRequestHelperFactory) {
            return;
        }
        self::$jci_DownloadItemsRequestHelperFactory = true;
    }

    public function initFields_DownloadItemsRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_DownloadItemsRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_DownloadItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\DownloadItemsRequestHelper())->jinit_DownloadItemsRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68684) {
            $jcN68684 = \JR::caught($jxN68684);
            if (($jcN68684 instanceof \java\lang\Exception)) {
                $e = $jcN68684;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68684;
            }
        }
    }
}

\admin\taghelpers\DownloadItemsRequestHelperFactory::jclinit();

