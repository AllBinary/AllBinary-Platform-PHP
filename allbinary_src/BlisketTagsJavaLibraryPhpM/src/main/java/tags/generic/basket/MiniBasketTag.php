<?php
// Generated Code Do Not Modify
namespace tags\generic\basket;

class MiniBasketTag extends \tags\StoreValidationTransformTag {
    public static $jci_MiniBasketTag = false;

    public static function jclinit() {
        if (self::$jci_MiniBasketTag) {
            return;
        }
        self::$jci_MiniBasketTag = true;
    }

    public function initFields_MiniBasketTag() {
        return $this;
    }
    public function jinit_MiniBasketTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_MiniBasketTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            $this->setName_1('Mini Basket View');
            $this->setObjectFile_1('views.generic.basket.mini.ValidationView');
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67438) {
            $jcN67438 = \JR::caught($jxN67438);
            if (($jcN67438 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN67438;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN67438 instanceof \java\lang\Exception)) {
                $e = $jcN67438;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67438;
            }
        }
    }
}

\tags\generic\basket\MiniBasketTag::jclinit();

