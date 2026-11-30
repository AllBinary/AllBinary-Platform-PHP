<?php
// Generated Code Do Not Modify
namespace admin\tags;

class MultipartRequestParamForwardTag extends \tags\CustomTagSupport {
    public $page = null;
    public $command = null;
    public $paramVector = null;
    public static $jci_MultipartRequestParamForwardTag = false;

    public static function jclinit() {
        if (self::$jci_MultipartRequestParamForwardTag) {
            return;
        }
        self::$jci_MultipartRequestParamForwardTag = true;
    }

    public function initFields_MultipartRequestParamForwardTag() {
        return $this;
    }

    public function jinit_MultipartRequestParamForwardTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_MultipartRequestParamForwardTag();
        return $this;
    }
    public function setPage_1($page) {
        $this->page = $page;
    }
    public function setCommand_1($command) {
        $this->command = $command;
    }
    public function setParamVector_1($paramVector) {
        $this->paramVector = $paramVector;
    }
    public function doStartTag_0() {
        try {
            $parentTag = $this->getParent_0();
            \admin\tags\ParentInventoryTagHelper::getInstance_0()->isValid_2($this, $parentTag);
            $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $hashMap->put_2(\admin\tags\AbTagData::$PARENT, $parentTag);
            $multipartRequestParamForwardHelper = (new \admin\taghelpers\MultipartRequestParamForwardHelper())->jinit_MultipartRequestParamForwardHelper_5($parentTag, $this->page, $this->command, $this->paramVector, $this->pageContext);
            $multipartRequestParamForwardHelper->forward_0();
            return \javax\servlet\jsp\tagext\Tag::$SKIP_BODY;
        } catch (\Throwable $jxN69213) {
            $jcN69213 = \JR::caught($jxN69213);
            if (($jcN69213 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69213;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return \javax\servlet\jsp\tagext\Tag::$SKIP_BODY;
            } else if (($jcN69213 instanceof \java\lang\Exception)) {
                $e = $jcN69213;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return \javax\servlet\jsp\tagext\Tag::$SKIP_BODY;
            } else {
                throw $jxN69213;
            }
        }
    }
}

\admin\tags\MultipartRequestParamForwardTag::jclinit();

