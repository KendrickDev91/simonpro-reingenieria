<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "tipo_financiadorinfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$tipo_financiador_view = new ctipo_financiador_view();
$Page =& $tipo_financiador_view;

// Page init
$tipo_financiador_view->Page_Init();

// Page main
$tipo_financiador_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($tipo_financiador->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var tipo_financiador_view = new ew_Page("tipo_financiador_view");

// page properties
tipo_financiador_view.PageID = "view"; // page ID
tipo_financiador_view.FormID = "ftipo_financiadorview"; // form ID
var EW_PAGE_ID = tipo_financiador_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
tipo_financiador_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
tipo_financiador_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
tipo_financiador_view.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<?php } ?>
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $tipo_financiador->TableCaption() ?>
<?php if ($tipo_financiador->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $tipo_financiador_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $tipo_financiador_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $tipo_financiador_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $tipo_financiador_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($tipo_financiador->Export == "") { ?>
<a href="<?php echo $tipo_financiador_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $tipo_financiador_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $tipo_financiador_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $tipo_financiador_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$tipo_financiador_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($tipo_financiador->tipo_financiador->Visible) { // tipo_financiador ?>
	<tr<?php echo $tipo_financiador->tipo_financiador->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $tipo_financiador->tipo_financiador->FldCaption() ?></td>
		<td<?php echo $tipo_financiador->tipo_financiador->CellAttributes() ?>>
<div<?php echo $tipo_financiador->tipo_financiador->ViewAttributes() ?>><?php echo $tipo_financiador->tipo_financiador->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($tipo_financiador->controlable->Visible) { // controlable ?>
	<tr<?php echo $tipo_financiador->controlable->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $tipo_financiador->controlable->FldCaption() ?></td>
		<td<?php echo $tipo_financiador->controlable->CellAttributes() ?>>
<div<?php echo $tipo_financiador->controlable->ViewAttributes() ?>><?php echo $tipo_financiador->controlable->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($tipo_financiador->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$tipo_financiador_view->Page_Terminate();
?>
<?php

//
// Page class
//
class ctipo_financiador_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'tipo_financiador';

	// Page object name
	var $PageObjName = 'tipo_financiador_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $tipo_financiador;
		if ($tipo_financiador->UseTokenInUrl) $PageUrl .= "t=" . $tipo_financiador->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $tipo_financiador;
		if ($tipo_financiador->UseTokenInUrl) {
			if ($objForm)
				return ($tipo_financiador->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($tipo_financiador->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ctipo_financiador_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (tipo_financiador)
		$GLOBALS["tipo_financiador"] = new ctipo_financiador();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'tipo_financiador', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $tipo_financiador;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$tipo_financiador->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$tipo_financiador->Export = $_POST["exporttype"];
		} else {
			$tipo_financiador->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $tipo_financiador->Export; // Get export parameter, used in header
		$gsExportFile = $tipo_financiador->TableVar; // Get export file, used in header
		if (@$_GET["tipo_financiador"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["tipo_financiador"]);
		}
		if ($tipo_financiador->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($tipo_financiador->Export == "word") {
			header('Content-Type: application/vnd.ms-word');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.doc');
		}

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $lDisplayRecs = 1;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $lRecCnt;
	var $arRecKey = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $tipo_financiador;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["tipo_financiador"] <> "") {
				$tipo_financiador->tipo_financiador->setQueryStringValue($_GET["tipo_financiador"]);
				$this->arRecKey["tipo_financiador"] = $tipo_financiador->tipo_financiador->QueryStringValue;
			} else {
				$sReturnUrl = "tipo_financiadorlist.php"; // Return to list
			}

			// Get action
			$tipo_financiador->CurrentAction = "I"; // Display form
			switch ($tipo_financiador->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "tipo_financiadorlist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($tipo_financiador->Export, array("html","word","excel","xml","csv","email"))) {
				if ($tipo_financiador->Export == "email" && $tipo_financiador->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$tipo_financiador->setExportReturnUrl($tipo_financiador->ViewUrl()); // Add key
				$this->ExportData();
				if ($tipo_financiador->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "tipo_financiadorlist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$tipo_financiador->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $tipo_financiador;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$tipo_financiador->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$tipo_financiador->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $tipo_financiador->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$tipo_financiador->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$tipo_financiador->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$tipo_financiador->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $tipo_financiador;

		// Call Recordset Selecting event
		$tipo_financiador->Recordset_Selecting($tipo_financiador->CurrentFilter);

		// Load List page SQL
		$sSql = $tipo_financiador->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$tipo_financiador->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $tipo_financiador;
		$sFilter = $tipo_financiador->KeyFilter();

		// Call Row Selecting event
		$tipo_financiador->Row_Selecting($sFilter);

		// Load SQL based on filter
		$tipo_financiador->CurrentFilter = $sFilter;
		$sSql = $tipo_financiador->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$tipo_financiador->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $tipo_financiador;
		$tipo_financiador->tipo_financiador->setDbValue($rs->fields('tipo_financiador'));
		$tipo_financiador->controlable->setDbValue($rs->fields('controlable'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $tipo_financiador;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "tipo_financiador=" . urlencode($tipo_financiador->tipo_financiador->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "tipo_financiador=" . urlencode($tipo_financiador->tipo_financiador->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "tipo_financiador=" . urlencode($tipo_financiador->tipo_financiador->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "tipo_financiador=" . urlencode($tipo_financiador->tipo_financiador->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "tipo_financiador=" . urlencode($tipo_financiador->tipo_financiador->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "tipo_financiador=" . urlencode($tipo_financiador->tipo_financiador->CurrentValue);
		$this->AddUrl = $tipo_financiador->AddUrl();
		$this->EditUrl = $tipo_financiador->EditUrl();
		$this->CopyUrl = $tipo_financiador->CopyUrl();
		$this->DeleteUrl = $tipo_financiador->DeleteUrl();
		$this->ListUrl = $tipo_financiador->ListUrl();

		// Call Row_Rendering event
		$tipo_financiador->Row_Rendering();

		// Common render codes for all row types
		// tipo_financiador

		$tipo_financiador->tipo_financiador->CellCssStyle = ""; $tipo_financiador->tipo_financiador->CellCssClass = "";
		$tipo_financiador->tipo_financiador->CellAttrs = array(); $tipo_financiador->tipo_financiador->ViewAttrs = array(); $tipo_financiador->tipo_financiador->EditAttrs = array();

		// controlable
		$tipo_financiador->controlable->CellCssStyle = ""; $tipo_financiador->controlable->CellCssClass = "";
		$tipo_financiador->controlable->CellAttrs = array(); $tipo_financiador->controlable->ViewAttrs = array(); $tipo_financiador->controlable->EditAttrs = array();
		if ($tipo_financiador->RowType == EW_ROWTYPE_VIEW) { // View row

			// tipo_financiador
			$tipo_financiador->tipo_financiador->ViewValue = $tipo_financiador->tipo_financiador->CurrentValue;
			$tipo_financiador->tipo_financiador->CssStyle = "";
			$tipo_financiador->tipo_financiador->CssClass = "";
			$tipo_financiador->tipo_financiador->ViewCustomAttributes = "";

			// controlable
			$tipo_financiador->controlable->ViewValue = $tipo_financiador->controlable->CurrentValue;
			$tipo_financiador->controlable->CssStyle = "";
			$tipo_financiador->controlable->CssClass = "";
			$tipo_financiador->controlable->ViewCustomAttributes = "";

			// tipo_financiador
			$tipo_financiador->tipo_financiador->HrefValue = "";
			$tipo_financiador->tipo_financiador->TooltipValue = "";

			// controlable
			$tipo_financiador->controlable->HrefValue = "";
			$tipo_financiador->controlable->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($tipo_financiador->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$tipo_financiador->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $tipo_financiador;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $tipo_financiador->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;
		$this->SetUpStartRec(); // Set up start record position

		// Set the last record to display
		if ($this->lDisplayRecs < 0) {
			$this->lStopRec = $this->lTotalRecs;
		} else {
			$this->lStopRec = $this->lStartRec + $this->lDisplayRecs - 1;
		}
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		if ($tipo_financiador->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($tipo_financiador, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($tipo_financiador->tipo_financiador);
				$ExportDoc->ExportCaption($tipo_financiador->controlable);
				$ExportDoc->EndExportRow();
			}
		}

		// Move to first record
		$this->lRecCnt = $this->lStartRec - 1;
		if (!$rs->EOF) {
			$rs->MoveFirst();
			if (!$bSelectLimit && $this->lStartRec > 1)
				$rs->Move($this->lStartRec - 1);
		}
		while (!$rs->EOF && $this->lRecCnt < $this->lStopRec) {
			$this->lRecCnt++;
			if (intval($this->lRecCnt) >= intval($this->lStartRec)) {
				$this->LoadRowValues($rs);

				// Render row
				$tipo_financiador->CssClass = "";
				$tipo_financiador->CssStyle = "";
				$tipo_financiador->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($tipo_financiador->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('tipo_financiador', $tipo_financiador->tipo_financiador->ExportValue($tipo_financiador->Export, $tipo_financiador->ExportOriginalValue));
					$XmlDoc->AddField('controlable', $tipo_financiador->controlable->ExportValue($tipo_financiador->Export, $tipo_financiador->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($tipo_financiador->tipo_financiador);
					$ExportDoc->ExportField($tipo_financiador->controlable);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($tipo_financiador->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($tipo_financiador->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($tipo_financiador->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($tipo_financiador->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($tipo_financiador->ExportReturnUrl());
		} else {
			echo $ExportDoc->Text;
		}
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}
}
?>
