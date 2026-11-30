<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp;

class Email extends \java\lang\Object_ implements \org\allbinary\logic\communication\smtp\EmailInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $msg = null;
    public $properties = null;
    public $bs = null;
    public $isDebug = false;
    public static $jci_Email = false;
    public static $DEBUG = 'mail.debug';
    public static $SMTP_HOST = 'mail.smtp.host';
    public static $SMTP_PORT = 'mail.smtp.port';
    public static $SMTP_USER = 'mail.smtp.user';
    public static $SMTP_RETURN_ADDRESS = 'mail.from';
    public static $SMTP_LOCAL_HOST = 'mail.smtp.localhost';

    public static function jclinit() {
        if (self::$jci_Email) {
            return;
        }
        self::$jci_Email = true;
    }

    public function initFields_Email() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_Email_7($from, $to, $subject, $server, $textBody, $htmlAttachment, $contentBase) {
        $this->jinit_Object_0();
        $this->initFields_Email();
        $this->isDebug = false;
        $this->init_7($from, $to, $subject, $server, $textBody, $htmlAttachment, $contentBase);
        return $this;
    }
    public function jinit_Email_8($from, $to, $subject, $server, $textBody, $htmlAttachment, $contentBase, $isDebug) {
        $this->jinit_Object_0();
        $this->initFields_Email();
        $this->isDebug = $isDebug;
        $this->init_7($from, $to, $subject, $server, $textBody, $htmlAttachment, $contentBase);
        return $this;
    }
    public function init_7($from, $to, $subject, $server, $textBody, $htmlAttachment, $contentBase) {
        try {
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            $mimeBodyParts = \JR::newArray(((!$stringValidationUtil->isEmpty_1($htmlAttachment)) ? 2 : 1), null);
            $mimeBodyParts[0] = (new \javax\mail\internet\MimeBodyPart())->jinit_MimeBodyPart_0();
            $mimeBodyParts[0]->setText_1($textBody);
            if ((!$stringValidationUtil->isEmpty_1($htmlAttachment))) {
                $internetHeaders = (new \javax\mail\internet\InternetHeaders())->jinit_InternetHeaders_0();
                $internetHeaders->addHeader_2('Content-Type', 'text/html');
                if ((!$stringValidationUtil->isEmpty_1($contentBase))) {
                    $internetHeaders->addHeader_2('Content-Base', $contentBase);
                }
                $mimeBodyParts[1] = (new \javax\mail\internet\MimeBodyPart())->jinit_MimeBodyPart_2($internetHeaders, \JS::getBytes_0($htmlAttachment));
            }
            $this->init_8($server, null, \JR::arr([(new \javax\mail\internet\InternetAddress())->jinit_InternetAddress_1($from)]), \JR::arr([(new \javax\mail\internet\InternetAddress())->jinit_InternetAddress_1($to)]), null, null, $subject, $mimeBodyParts);
        } catch (\Throwable $jxN73850) {
            $jcN73850 = \JR::caught($jxN73850);
            if (($jcN73850 instanceof \java\lang\Exception)) {
                $e = $jcN73850;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'emailConstructor', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN73850;
            }
        }
    }
    public function init_8($server, $authenticator, $addresses_from, $addresses_to, $addresses_cc, $addresses_bcc, $subject, $mimeBodyParts) {
        $this->properties = (new \java\util\Properties())->jinit_Properties_0();
        $this->properties->put_2(self::$SMTP_HOST, $server);
        try {
            $hostName = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($hostName)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                    $this->logUtil->putF_3('Unable to get HostName so using fake', $this, 'init()');
                }
                $this->properties->put_2(self::$SMTP_LOCAL_HOST, 'FakeHostName');
            }
        } catch (\Throwable $jxN74976) {
            $jcN74976 = \JR::caught($jxN74976);
            if (($jcN74976 instanceof \java\lang\Exception)) {
                $e = $jcN74976;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $this->logUtil->put_4('Continuing on Exception: Unable to get HostName', $this, 'init()', $e);
            }
            $this->properties->put_2(self::$SMTP_LOCAL_HOST, 'FakeHostName');
            } else {
                throw $jxN74976;
            }
        }
        if ($this->isDebug) {
            $this->properties->put_2(self::$DEBUG, 'true');
        }
        $session = \javax\mail\Session::getInstance_2($this->properties, $authenticator);
        if ($this->isDebug) {
            $session->setDebug_1(true);
            $this->bs = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $printStream = (new \java\io\PrintStream())->jinit_PrintStream_1($this->bs);
            $session->setDebugOut_1($printStream);
        }
        $this->msg = (new \javax\mail\internet\MimeMessage())->jinit_MimeMessage_1($session);
        $this->msg->addFrom_1($addresses_from);
        $this->msg->setRecipients_2(\javax\mail\Message_jstatics::$RecipientType->TO, $addresses_to);
        $this->msg->setRecipients_2(\javax\mail\Message_jstatics::$RecipientType->CC, $addresses_cc);
        $this->msg->setRecipients_2(\javax\mail\Message_jstatics::$RecipientType->BCC, $addresses_bcc);
        $this->msg->setSubject_1($subject);
        $mimeMultipart = (new \javax\mail\internet\MimeMultipart())->jinit_MimeMultipart_0();
        $i = 0;
        for (; ($i < \count($mimeBodyParts)); $i = \JR::i32($i + 1)) {
            $mimeMultipart->addBodyPart_1($mimeBodyParts[$i]);
        }
        $this->msg->setContent_1($mimeMultipart);
    }
    public function getMimeMessage_0() {
        return $this->msg;
    }
    public function getDebugInfo_0() {
        if ($this->isDebug) {
            return ('More Logging Before This To Standard Out: ' . \JR::str(\JR::newString($this->bs->toString_0())));
        } else {
            return 'Debugging Is Off';
        }
    }
    public function log_0() {
        return ("\nHashMap: " . \JR::s($this->toHashMap_0()->toString_0()));
    }
    public function toHashMap_0() {
        try {
            $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $hashMap->put_2(\org\allbinary\logic\communication\smtp\EmailData::$SERVER, $this->properties->get_1(self::$SMTP_HOST));
            $addresses = $this->msg->getFrom_0();
            if (($addresses !== null)) {
                $index = 0;
                for (; ($index < \count($addresses)); $index = \JR::i32($index + 1)) {
                    $hashMap->put_2(\org\allbinary\logic\communication\smtp\EmailData::$FROM, \JV::toString_0($addresses[$index]));
                }
            }
            $addresses = $this->msg->getRecipients_1(\javax\mail\Message_jstatics::$RecipientType->TO);
            if (($addresses !== null)) {
                $index = 0;
                for (; ($index < \count($addresses)); $index = \JR::i32($index + 1)) {
                    $hashMap->put_2(\org\allbinary\logic\communication\smtp\EmailData::$TO, \JV::toString_0($addresses[$index]));
                }
            }
            $addresses = $this->msg->getRecipients_1(\javax\mail\Message_jstatics::$RecipientType->CC);
            if (($addresses !== null)) {
                $index = 0;
                for (; ($index < \count($addresses)); $index = \JR::i32($index + 1)) {
                    $hashMap->put_2(\org\allbinary\logic\communication\smtp\EmailData::$CC, \JV::toString_0($addresses[$index]));
                }
            }
            $addresses = $this->msg->getRecipients_1(\javax\mail\Message_jstatics::$RecipientType->BCC);
            if (($addresses !== null)) {
                $index = 0;
                for (; ($index < \count($addresses)); $index = \JR::i32($index + 1)) {
                    $hashMap->put_2(\org\allbinary\logic\communication\smtp\EmailData::$BCC, \JV::toString_0($addresses[$index]));
                }
            }
            $hashMap->put_2(\org\allbinary\logic\communication\smtp\EmailData::$SUBJECT, $this->msg->getSubject_0());
            $mimeMultipart = $this->msg->getContent_0();
            if (($mimeMultipart !== null)) {
                $index = 0;
                for (; ($index < $mimeMultipart->getCount_0()); $index = \JR::i32($index + 1)) {
                    $content = $mimeMultipart->getBodyPart_1($index)->getContent_0();
                    $hashMap->put_2(\org\allbinary\logic\communication\smtp\EmailData::$CONTENT, $content);
                }
            }
            return $hashMap;
        } catch (\Throwable $jxN76638) {
            $jcN76638 = \JR::caught($jxN76638);
            if (($jcN76638 instanceof \java\lang\Exception)) {
                $e = $jcN76638;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toHashMap()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN76638;
            }
        }
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\communication\smtp\EmailData::$NAME, $this->toHashMap_0());
        return $node;
    }
    public function toXmlDoc_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED));
    }
}

\org\allbinary\logic\communication\smtp\Email::jclinit();

