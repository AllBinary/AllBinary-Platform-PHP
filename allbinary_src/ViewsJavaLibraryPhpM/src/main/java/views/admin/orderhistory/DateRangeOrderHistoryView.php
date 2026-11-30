<?php
// Generated Code Do Not Modify
namespace views\admin\orderhistory;

class DateRangeOrderHistoryView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\control\validate\ValidationComponentInterface, \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $VIEWALLORDERS = null;
    public $VIEWORDERSINLASTHOUR = null;
    public $VIEWORDERSINLASTDAY = null;
    public $VIEWORDERSINLASTWEEK = null;
    public $VIEWORDERSINLAST30DAYS = null;
    public $request = null;
    public $shipped = null;
    public $partiallyShipped = null;
    public $processing = null;
    public $preprocessing = null;
    public $cancelled = null;
    public $dateType = null;
    public $toDate = null;
    public $fromDate = null;
    public $fromYear = null;
    public $fromMonth = null;
    public $fromDay = null;
    public $fromHour = null;
    public $toYear = null;
    public $toMonth = null;
    public $toDay = null;
    public $toHour = null;
    public $command = null;
    public $ON = null;
    public $MAXLEN = 0;
    public static $jci_DateRangeOrderHistoryView = false;

    public static function jclinit() {
        if (self::$jci_DateRangeOrderHistoryView) {
            return;
        }
        self::$jci_DateRangeOrderHistoryView = true;
    }

    public function initFields_DateRangeOrderHistoryView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->VIEWALLORDERS = 'View All';
        $this->VIEWORDERSINLASTHOUR = 'Last Hour';
        $this->VIEWORDERSINLASTDAY = 'Last Day';
        $this->VIEWORDERSINLASTWEEK = 'Last Week';
        $this->VIEWORDERSINLAST30DAYS = '30 Days';
        $this->ON = 'on';
        $this->MAXLEN = 15;
        return $this;
    }
    public function jinit_DateRangeOrderHistoryView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_DateRangeOrderHistoryView();
        $this->request = $this->getPageContext_0()->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->dateType = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$DATETYPE);
        $this->preprocessing = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSINGNAME);
        $this->shipped = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDNAME);
        $this->partiallyShipped = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPEDNAME);
        $this->processing = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSINGNAME);
        $this->cancelled = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLEDNAME);
        $this->fromYear = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$FROMYEAR);
        $this->fromMonth = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$FROMMONTH);
        $this->fromDay = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$FROMDAY);
        $this->fromHour = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$FROMHOUR);
        $this->toYear = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TOYEAR);
        $this->toMonth = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TOMONTH);
        $this->toDay = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TODAY);
        $this->toHour = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TOHOUR);
        $this->command = $this->request->getParameter_1(\org\allbinary\globals\GLOBALS2::$ADMINCOMMAND);
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN76482) {
            $jcN76482 = \JR::caught($jxN76482);
            if (($jcN76482 instanceof \java\lang\Exception)) {
                $e = $jcN76482;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN76482;
            }
        }
    }
    public function toXmlNode_1($document) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Attempt to View orders in (fromDate=');
                $stringBuffer->append_1($this->fromDate);
                $stringBuffer->append_1(',toDate=');
                $stringBuffer->append_1($this->toDate);
                $stringBuffer->append_1(') and status');
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'view');
            }
            $node = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ORDERS);
            if ((($this->preprocessing !== null) && (\JS::compareTo_1($this->preprocessing, $this->ON) == 0))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Adding Preprocessing Orders', $this, 'toXmlNode');
                }
                $orderHistoryVector = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->getOrders_3(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSING, $this->fromDate, $this->toDate);
                $size = $orderHistoryVector->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $orderHistory = $orderHistoryVector->get_1($index);
                    $node->appendChild_1($orderHistory->toXmlNode_1($document));
                }
            }
            if ((($this->shipped !== null) && (\JS::compareTo_1($this->shipped, $this->ON) == 0))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Adding Shipped Orders', $this, 'toXmlNode');
                }
                $orderHistoryVector = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->getOrders_3(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPED, $this->fromDate, $this->toDate);
                $size = $orderHistoryVector->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $orderHistory = $orderHistoryVector->get_1($index);
                    $node->appendChild_1($orderHistory->toXmlNode_1($document));
                }
            }
            if ((($this->partiallyShipped !== null) && (\JS::compareTo_1($this->partiallyShipped, $this->ON) == 0))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Adding Partially Shipped Orders', $this, 'toDomNode');
                }
                $orderHistoryVector = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->getOrders_3(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPED, $this->fromDate, $this->toDate);
                $size = $orderHistoryVector->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $orderHistory = $orderHistoryVector->get_1($index);
                    $node->appendChild_1($orderHistory->toXmlNode_1($document));
                }
            }
            if ((($this->processing !== null) && (\JS::compareTo_1($this->processing, $this->ON) == 0))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Adding Processing Orders', $this, 'toXmlNode');
                }
                $orderHistoryVector = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->getOrders_3(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSING, $this->fromDate, $this->toDate);
                $size = $orderHistoryVector->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $orderHistory = $orderHistoryVector->get_1($index);
                    $node->appendChild_1($orderHistory->toXmlNode_1($document));
                }
            }
            if ((($this->cancelled !== null) && (\JS::compareTo_1($this->cancelled, $this->ON) == 0))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Adding Cancelled Orders', $this, 'view');
                }
                $orderHistoryVector = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->getOrders_3(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLED, $this->fromDate, $this->toDate);
                $size = $orderHistoryVector->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $orderHistory = $orderHistoryVector->get_1($index);
                    $node->appendChild_1($orderHistory->toXmlNode_1($document));
                }
            }
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSINGNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSING));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSINGNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSING));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLEDNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLED));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPEDNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPED));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPED));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\globals\GLOBALS2::$VIEWNAME, \org\allbinary\globals\GLOBALS2::$VIEW));
            return $node;
        } catch (\Throwable $jxN76730) {
            $jcN76730 = \JR::caught($jxN76730);
            if (($jcN76730 instanceof \java\lang\Exception)) {
                $e = $jcN76730;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            return null;
            } else {
                throw $jxN76730;
            }
        }
    }
    public function isValid_0() {
        try {
            $isValid = true;
            if ((($this->dateType === null) || (((\JS::compareTo_1($this->dateType, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TYPELONG) != 0) && (\JS::compareTo_1($this->dateType, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TYPECAESAR) != 0))))) {
                $isValid = false;
            }
            if (($this->dateType !== null)) {
                if ((\JS::compareTo_1($this->dateType, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TYPELONG) == 0)) {
                    $calendar = \java\util\Calendar::getInstance_0();
                    $currentTime = $calendar->getTimeInMillis_0();
                    $rangeDate = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
                    if ((\JS::compareTo_1($this->command, $this->VIEWORDERSINLASTHOUR) == 0)) {
                        $oneHour = \JR::lmul(\JR::lmul(60, 60), 1000);
                        $rangeDate = \JN::toString_0(\JR::box('Long', $oneHour));
                    } else if ((\JS::compareTo_1($this->command, $this->VIEWORDERSINLASTDAY) == 0)) {
                        $oneDay = \JR::lmul(\JR::lmul(\JR::lmul(24, 60), 60), 1000);
                        $rangeDate = \JN::toString_0(\JR::box('Long', $oneDay));
                    } else if ((\JS::compareTo_1($this->command, $this->VIEWORDERSINLASTWEEK) == 0)) {
                        $oneWeek = \JR::lmul(\JR::lmul(\JR::lmul(\JR::lmul(7, 24), 60), 60), 1000);
                        $rangeDate = \JN::toString_0(\JR::box('Long', $oneWeek));
                    } else if ((\JS::compareTo_1($this->command, $this->VIEWORDERSINLAST30DAYS) == 0)) {
                        $thirtyDays = \JR::lmul(\JR::lmul(\JR::lmul(\JR::lmul(30, 24), 60), 60), 1000);
                        $rangeDate = \JN::toString_0(\JR::box('Long', $thirtyDays));
                    } else if ((\JS::compareTo_1($this->command, $this->VIEWALLORDERS) == 0)) {
                        $rangeDate = \JN::toString_0(\JR::box('Long', $currentTime));
                    }
                    $rangeDateLong = \JN::longValue_0(\JR::box('Long', $rangeDate));
                    $this->fromDate = \JN::toString_0(\JR::box('Long', \JR::lsub($currentTime, $rangeDateLong)));
                    $time = \JR::newString(\JN::toString_0(\JR::box('Long', $currentTime)));
                    $this->toDate = $time;
                } else if ((\JS::compareTo_1($this->dateType, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TYPECAESAR) == 0)) {
                    $calendar = \java\util\Calendar::getInstance_0();
                    \org\allbinary\time\TimeUtil::getInstance_0()->setCalendar_5($calendar, $this->fromYear, $this->fromMonth, $this->fromDay, $this->fromHour);
                    $this->fromDate = \JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0()));
                    \org\allbinary\time\TimeUtil::getInstance_0()->setCalendar_5($calendar, $this->toYear, $this->toMonth, $this->toDay, $this->toHour);
                    $this->toDate = \JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0()));
                }
                if ((\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->toDate) || (\JS::length_0($this->toDate) > $this->MAXLEN))) {
                    $isValid = false;
                }
                if ((\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->fromDate) || (\JS::length_0($this->fromDate) > $this->MAXLEN))) {
                    $isValid = false;
                }
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Attempt to View orders in (fromDate=');
                $stringBuffer->append_1($this->fromDate);
                $stringBuffer->append_1(',toDate=');
                $stringBuffer->append_1($this->toDate);
                $stringBuffer->append_1(')');
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
            }
            return $isValid;
        } catch (\Throwable $jxN80311) {
            $jcN80311 = \JR::caught($jxN80311);
            if (($jcN80311 instanceof \java\lang\Exception)) {
                $e = $jcN80311;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->put_4('Exception in validation', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN80311;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        try {
            $result = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((($this->dateType === null) || (((\JS::compareTo_1($this->dateType, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TYPELONG) != 0) && (\JS::compareTo_1($this->dateType, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TYPECAESAR) != 0))))) {
                $result->append_1('DATETYPE not recognized');
            }
            if ((\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->toDate) || (\JS::length_0($this->toDate) > $this->MAXLEN))) {
                $result->append_1('Invalid To Date');
            }
            if ((\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->fromDate) || (\JS::length_0($this->fromDate) > $this->MAXLEN))) {
                $result->append_1('Invalid From Date');
            }
            return $result->toString_0();
        } catch (\Throwable $jxN82997) {
            $jcN82997 = \JR::caught($jxN82997);
            if (($jcN82997 instanceof \java\lang\Exception)) {
                $e = $jcN82997;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN82997;
            }
        }
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\orderhistory\DateRangeOrderHistoryView::jclinit();

