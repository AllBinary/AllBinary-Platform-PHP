<?php
// Generated Code Do Not Modify
namespace admin\tags;

class DownloadItemsTag extends \admin\tags\TableTag {
    public static $jci_DownloadItemsTag = false;

    public static function jclinit() {
        if (self::$jci_DownloadItemsTag) {
            return;
        }
        self::$jci_DownloadItemsTag = true;
    }

    public function initFields_DownloadItemsTag() {
        return $this;
    }
    public function jinit_DownloadItemsTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_DownloadItemsTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\DownloadItemsHelperFactory())->jinit_DownloadItemsHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\DownloadItemsRequestHelperFactory())->jinit_DownloadItemsRequestHelperFactory_0());
        return $this;
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    if (((((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$BACKUP) != 0) && (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$RESTORE) != 0)) && (\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->CREATE) != 0)) && (\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DROP) != 0))) {
                        $parentTag = $this->getParent_0();
                        \admin\tags\ParentInventoryTagHelper::getInstance_0()->isValid_2($this, $parentTag);
                        $this->getPropertiesHashMap_0()->put_2(\admin\tags\AbTagData::$PARENT, $parentTag);
                    }
                    return parent::doStartTag_0();
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN68335) {
            $jcN68335 = \JR::caught($jxN68335);
            if (($jcN68335 instanceof \java\lang\Exception)) {
                $e = $jcN68335;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN68335;
            }
        }
    }
}

\admin\tags\DownloadItemsTag::jclinit();

