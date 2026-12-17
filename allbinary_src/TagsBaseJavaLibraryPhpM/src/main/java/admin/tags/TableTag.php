<?php
// Generated Code Do Not Modify
namespace admin\tags;

class TableTag extends \tags\PropertiesTag {
    public $logUtil = null;
    public $enabled = null;
    public $tagHelperFactoryInterface = null;
    public $tagRequestHelperFactoryInterface = null;
    public $requestObject = null;
    public $current = null;
    public $total = null;
    public static $jci_TableTag = false;

    public static function jclinit() {
        if (self::$jci_TableTag) {
            return;
        }
        self::$jci_TableTag = true;
    }

    public function initFields_TableTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TableTag_0() {
        $this->jinit_PropertiesTag_0();
        $this->initFields_TableTag();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function setIsSelected_1($enabled) {
        $this->enabled = $enabled;
    }
    public function isEnabled_0() {
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->enabled))) {
            if ((\org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->getFromString_1($this->enabled) || (\JS::compareTo_1($this->enabled, 'on') == 0))) {
                return true;
            }
        }
        return false;
    }
    public function setTagHelperFactory_1($tagHelperFactoryInterface) {
        $this->tagHelperFactoryInterface = $tagHelperFactoryInterface;
    }
    public function getTagHelperFactoryInterface_0() {
        return $this->tagHelperFactoryInterface;
    }
    public function setTagRequestHelperFactory_1($tagHelperFactoryInterface) {
        $this->tagRequestHelperFactoryInterface = $tagHelperFactoryInterface;
    }
    public function getTagRequestHelperFactoryInterface_0() {
        return $this->tagRequestHelperFactoryInterface;
    }
    public function setCurrent_1($current) {
        $this->current = $current;
    }
    public function getCurrent_0() {
        return $this->current;
    }
    public function setTotal_1($total) {
        $this->total = $total;
    }
    public function getTotal_0() {
        return $this->total;
    }
    public function drop_0() {
        try {
            $anyType = $this->getTagHelperFactoryInterface_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('drop', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN71823) {
            $jcN71823 = \JR::caught($jxN71823);
            if (($jcN71823 instanceof \java\lang\Exception)) {
                $e = $jcN71823;
            $error = 'Failed to drop table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN71823;
            }
        }
    }
    public function create_0() {
        try {
            $anyType = $this->getTagHelperFactoryInterface_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('create', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN72339) {
            $jcN72339 = \JR::caught($jxN72339);
            if (($jcN72339 instanceof \java\lang\Exception)) {
                $e = $jcN72339;
            $error = 'Failed to create table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN72339;
            }
        }
    }
    public function restore_0() {
        try {
            $anyType = $this->getTagHelperFactoryInterface_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('restore', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN72840) {
            $jcN72840 = \JR::caught($jxN72840);
            if (($jcN72840 instanceof \java\lang\Exception)) {
                $e = $jcN72840;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN72840;
            }
        }
    }
    public function backup_0() {
        try {
            $anyType = $this->getTagHelperFactoryInterface_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('backup', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN73341) {
            $jcN73341 = \JR::caught($jxN73341);
            if (($jcN73341 instanceof \java\lang\Exception)) {
                $e = $jcN73341;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN73341;
            }
        }
    }
    public function insert_0() {
        try {
            $helperClass = \JR::getClass($this->requestObject);
            $method = $helperClass->getMethod_2('insert', null);
            $result = $method->invoke_2($this->requestObject, null);
            return $result;
        } catch (\Throwable $jxN73842) {
            $jcN73842 = \JR::caught($jxN73842);
            if (($jcN73842 instanceof \java\lang\Exception)) {
                $e = $jcN73842;
            $error = 'Failed to insert';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insert()', $e);
            }
            return $error;
            } else {
                throw $jxN73842;
            }
        }
    }
    public function delete_0() {
        try {
            $helperClass = \JR::getClass($this->requestObject);
            $method = $helperClass->getMethod_2($this->commonStrings->delete, null);
            $result = $method->invoke_2($this->requestObject, null);
            return $result;
        } catch (\Throwable $jxN74274) {
            $jcN74274 = \JR::caught($jxN74274);
            if (($jcN74274 instanceof \java\lang\Exception)) {
                $e = $jcN74274;
            $error = 'Failed to delete';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN74274;
            }
        }
    }
    public function update_0() {
        try {
            $helperClass = \JR::getClass($this->requestObject);
            $method = $helperClass->getMethod_2('update', null);
            $result = $method->invoke_2($this->requestObject, null);
            return $result;
        } catch (\Throwable $jxN74718) {
            $jcN74718 = \JR::caught($jxN74718);
            if (($jcN74718 instanceof \java\lang\Exception)) {
                $e = $jcN74718;
            $error = 'Failed to update';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN74718;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $request = $this->pageContext->getRequest_0();
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('TableTag Helper: ');
                $stringBuffer->append_1(\JR::getClass($this->getTagHelperFactoryInterface_0())->getName_0());
                $stringBuffer->append_1(' Request URI: ');
                $stringBuffer->append_1($request->getRequestURI_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->tagStrings->DO_START_TAG);
            }
            if (($this->getTagRequestHelperFactoryInterface_0() !== null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                    $this->logUtil->putF_3(('TableTag RequestHelper: ' . \JR::s(\JR::getClass($this->getTagRequestHelperFactoryInterface_0())->getName_0())), $this, $this->tagStrings->DO_START_TAG);
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                    $this->logUtil->putF_3('TableTag RequestHelper: null', $this, $this->tagStrings->DO_START_TAG);
                }
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $this->logUtil->putF_3(('TableTag this.getCommand(): ' . \JR::str($this->getCommand_0())), $this, $this->tagStrings->DO_START_TAG);
            }
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    if ((((((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0) || (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\logic\communication\sql\SqlStrings::getInstance_0()->INSERT_INTO) == 0)) || (\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) || (\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0)) || (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\logic\communication\sql\SqlStrings::getInstance_0()->UPDATE) == 0))) {
                        $this->requestObject = $this->getTagRequestHelperFactoryInterface_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
                    }
                    if (((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0) || (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\logic\communication\sql\SqlStrings::getInstance_0()->INSERT_INTO) == 0))) {
                        $this->insert_0();
                    } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) {
                        $this->delete_0();
                    } else if (((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0) || (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\logic\communication\sql\SqlStrings::getInstance_0()->UPDATE) == 0))) {
                        $this->update_0();
                    }
                    if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$BACKUP) == 0)) {
                        $output = $this->backup_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                        }
                        return static::$SKIP_BODY;
                    } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$RESTORE) == 0)) {
                        $this->getPropertiesHashMap_0()->put_2('current', $this->getCurrent_0());
                        $this->getPropertiesHashMap_0()->put_2('total', $this->getTotal_0());
                        $output = $this->restore_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                        }
                        return static::$SKIP_BODY;
                    } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DROP) == 0)) {
                        $output = $this->drop_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                        }
                        return static::$SKIP_BODY;
                    } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->CREATE) == 0)) {
                        $output = $this->create_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                        }
                        return static::$SKIP_BODY;
                    } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0)) {
                        $output = $this->insert_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                        }
                    } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) {
                        $output = $this->delete_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                        }
                    } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0)) {
                        $output = $this->update_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                        }
                    }
                }
            }
            return static::$EVAL_BODY_INCLUDE;
        } catch (\Throwable $jxN75154) {
            $jcN75154 = \JR::caught($jxN75154);
            if (($jcN75154 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN75154;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN75154 instanceof \java\lang\Exception)) {
                $e = $jcN75154;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN75154;
            }
        }
    }
}

\admin\tags\TableTag::jclinit();

