<?php
// Generated Code Do Not Modify
namespace tags\admin\storefront\statistics;

class StoreFrontStatisticsTag extends \tags\StoreValidationTransformTag {
    public static $jci_StoreFrontStatisticsTag = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontStatisticsTag) {
            return;
        }
        self::$jci_StoreFrontStatisticsTag = true;
    }

    public function initFields_StoreFrontStatisticsTag() {
        return $this;
    }
    public function jinit_StoreFrontStatisticsTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_StoreFrontStatisticsTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    $this->setName_1('Validation StoreFrontStatistics View');
                    $this->setObjectFile_1('views.admin.storefront.statistics.ValidationStoreFrontStatisticsView');
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67443) {
            $jcN67443 = \JR::caught($jxN67443);
            if (($jcN67443 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN67443;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN67443 instanceof \java\lang\Exception)) {
                $e = $jcN67443;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67443;
            }
        }
    }
}

\tags\admin\storefront\statistics\StoreFrontStatisticsTag::jclinit();

