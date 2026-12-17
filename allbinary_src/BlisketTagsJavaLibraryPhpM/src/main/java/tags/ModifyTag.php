<?php
// Generated Code Do Not Modify
namespace tags;

class ModifyTag extends \tags\HelperTag {
    public $logUtil = null;
    public static $jci_ModifyTag = false;

    public static function jclinit() {
        if (self::$jci_ModifyTag) {
            return;
        }
        self::$jci_ModifyTag = true;
    }

    public function initFields_ModifyTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ModifyTag_1($tagHelperFactoryInterface) {
        $this->jinit_HelperTag_1($tagHelperFactoryInterface);
        $this->initFields_ModifyTag();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function insert_0() {
        try {
            $helperClass = \JR::getClass($this->getHelper_0());
            $method = $helperClass->getMethod_2('insert', null);
            $result = $method->invoke_2($this->getHelper_0(), null);
            return $result;
        } catch (\Throwable $jxN69752) {
            $jcN69752 = \JR::caught($jxN69752);
            if (($jcN69752 instanceof \java\lang\Exception)) {
                $e = $jcN69752;
            $error = 'Failed to insert';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insert()', $e);
            }
            return $error;
            } else {
                throw $jxN69752;
            }
        }
    }
    public function delete_0() {
        try {
            $helperClass = \JR::getClass($this->getHelper_0());
            $method = $helperClass->getMethod_2($this->commonStrings->delete, null);
            $result = $method->invoke_2($this->getHelper_0(), null);
            return $result;
        } catch (\Throwable $jxN70184) {
            $jcN70184 = \JR::caught($jxN70184);
            if (($jcN70184 instanceof \java\lang\Exception)) {
                $e = $jcN70184;
            $error = 'Failed to delete';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN70184;
            }
        }
    }
    public function update_0() {
        try {
            $helperClass = \JR::getClass($this->getHelper_0());
            $method = $helperClass->getMethod_2('update', null);
            $result = $method->invoke_2($this->getHelper_0(), null);
            return $result;
        } catch (\Throwable $jxN70628) {
            $jcN70628 = \JR::caught($jxN70628);
            if (($jcN70628 instanceof \java\lang\Exception)) {
                $e = $jcN70628;
            $error = 'Failed to update';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN70628;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $request = $this->pageContext->getRequest_0();
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Command: ');
                $stringBuffer->append_1($this->getCommand_0());
                $stringBuffer->append_1(' Request URI: ');
                $stringBuffer->append_1($request->getRequestURI_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->tagStrings->DO_START_TAG);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            }
            if (($this->getCommand_0() !== null)) {
                $this->setHelper_0();
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                if ((\JV::compareTo_1($this->getCommand_0(), $commonStrings->INSERT) == 0)) {
                    $output = $this->insert_0();
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                        $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                    }
                } else if ((\JV::compareTo_1($this->getCommand_0(), $commonStrings->DELETE) == 0)) {
                    $output = $this->delete_0();
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                        $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                    }
                } else if ((\JV::compareTo_1($this->getCommand_0(), $commonStrings->UPDATE) == 0)) {
                    $output = $this->update_0();
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                        $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                    }
                }
            }
            return $this->EVAL_BODY_INCLUDE;
        } catch (\Throwable $jxN71060) {
            $jcN71060 = \JR::caught($jxN71060);
            if (($jcN71060 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71060;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71060 instanceof \java\lang\Exception)) {
                $e = $jcN71060;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71060;
            }
        }
    }
}

\tags\ModifyTag::jclinit();

