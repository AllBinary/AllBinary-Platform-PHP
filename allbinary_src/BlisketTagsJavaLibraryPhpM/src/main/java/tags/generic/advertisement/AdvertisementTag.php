<?php
// Generated Code Do Not Modify
namespace tags\generic\advertisement;

class AdvertisementTag extends \tags\StoreValidationTransformTag {
    public static $jci_AdvertisementTag = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementTag) {
            return;
        }
        self::$jci_AdvertisementTag = true;
    }

    public function initFields_AdvertisementTag() {
        return $this;
    }
    public function jinit_AdvertisementTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_AdvertisementTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            $this->setName_1('Basic Ad View');
            $this->setObjectFile_1('views.generic.advertisement.ValidationView');
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67399) {
            $jcN67399 = \JR::caught($jxN67399);
            if (($jcN67399 instanceof \java\lang\Exception)) {
                $e = $jcN67399;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67399;
            }
        }
    }
}

\tags\generic\advertisement\AdvertisementTag::jclinit();

