<?php
// Generated Code Do Not Modify
namespace tags\admin\payment\gateways;

class ViewExistingTag extends \tags\StoreValidationTransformTag {
    public static $jci_ViewExistingTag = false;

    public static function jclinit() {
        if (self::$jci_ViewExistingTag) {
            return;
        }
        self::$jci_ViewExistingTag = true;
    }

    public function initFields_ViewExistingTag() {
        return $this;
    }
    public function jinit_ViewExistingTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_ViewExistingTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    $this->setName_1('Validation User View');
                    $this->setObjectFile_1('views.admin.payment.gateways.SelectExistingValidationView');
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67404) {
            $jcN67404 = \JR::caught($jxN67404);
            if (($jcN67404 instanceof \java\lang\Exception)) {
                $e = $jcN67404;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67404;
            }
        }
    }
}

\tags\admin\payment\gateways\ViewExistingTag::jclinit();

