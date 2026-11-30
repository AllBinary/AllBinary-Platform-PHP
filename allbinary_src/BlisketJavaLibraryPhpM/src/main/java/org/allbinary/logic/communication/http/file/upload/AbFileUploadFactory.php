<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\file\upload;

class AbFileUploadFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_AbFileUploadFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbFileUploadFactory) {
            return;
        }
        self::$jci_AbFileUploadFactory = true;
        self::$instance = (new \org\allbinary\logic\communication\http\file\upload\AbFileUploadFactory())->jinit_AbFileUploadFactory_0();
    }

    public function initFields_AbFileUploadFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AbFileUploadFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AbFileUploadFactory();
        return $this;
    }
    public function getFileItemStreamList_1($httpServletRequest) {
        try {
            $fileUpload = (new \org\allbinary\logic\communication\http\file\upload\AbFileUpload())->jinit_AbFileUpload_1((new \org\allbinary\logic\communication\http\AbFileItemFactory())->jinit_AbFileItemFactory_0());
            $iterator = $fileUpload->getItemIterator_1($httpServletRequest);
            $items = (new \java\util\ArrayList())->jinit_ArrayList_0();
            while ($iterator->hasNext_0()) {
                $fileItemStream = $iterator->next_0();
                \org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::log_1($fileItemStream);
                $fileItem = (new \org\allbinary\logic\communication\http\file\upload\AbFileItem())->jinit_AbFileItem_3($fileItemStream->getName_0(), $fileItemStream->getFieldName_0(), \org\apache\commons\fileupload\FileItemUtil::getInstance_0()->getBytes_1($fileItemStream));
                $items->add_1($fileItem);
            }
            return $items;
        } catch (\Throwable $jxN77744) {
            $jcN77744 = \JR::caught($jxN77744);
            if (($jcN77744 instanceof \java\lang\Exception)) {
                $e = $jcN77744;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'get()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN77744;
            }
        }
    }
    public function getFileItemList_1($httpServletRequest) {
        try {
            $abFileUpload = (new \org\allbinary\logic\communication\http\file\upload\AbFileUpload())->jinit_AbFileUpload_1((new \org\allbinary\logic\communication\http\AbFileItemFactory())->jinit_AbFileItemFactory_0());
            return $abFileUpload->parseRequest_1($httpServletRequest);
        } catch (\Throwable $jxN78429) {
            $jcN78429 = \JR::caught($jxN78429);
            if (($jcN78429 instanceof \java\lang\Exception)) {
                $e = $jcN78429;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'get()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN78429;
            }
        }
    }
}

\org\allbinary\logic\communication\http\file\upload\AbFileUploadFactory::jclinit();

