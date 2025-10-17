<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "subestadoinfo.php" ?>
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
$subestado_view = new csubestado_view();
$Page =& $subestado_view;

// Page init
$subestado_view->Page_Init();

// Page main
$subestado_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($subestado->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var subestado_view = new ew_Page("subestado_view");

// page properties
subestado_view.PageID = "view"; // page ID
subestado_view.FormID = "fsubestadoview"; // form ID
var EW_PAGE_ID = subestado_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
subestado_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
subestado_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
subestado_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $subestado->TableCaption() ?>
<?php if ($subestado->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $subestado_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $subestado_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $subestado_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $subestado_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($subestado->Export == "") { ?>
<a href="<?php echo $subestado_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $subestado_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $subestado_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $subestado_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$subestado_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($subestado->sub_cod->Visible) { // sub_cod ?>
	<tr<?php echo $subestado->sub_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $subestado->sub_cod->FldCaption() ?></td>
		<td<?php echo $subestado->sub_cod->CellAttributes() ?>>
<div<?php echo $subestado->sub_cod->ViewAttributes() ?>><?php echo $subestado->sub_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($subestado->sub_sta->Visible) { // sub_sta ?>
	<tr<?php echo $subestado->sub_sta->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $subestado->sub_sta->FldCaption() ?></td>
		<td<?php echo $subestado->sub_sta->CellAttributes() ?>>
<div<?php echo $subestado->sub_sta->ViewAttributes() ?>><?php echo $subestado->sub_sta->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($subestado->sub_nom->Visible) { // sub_nom ?>
	<tr<?php echo $subestado->sub_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $subestado->sub_nom->FldCaption() ?></td>
		<td<?php echo $subestado->sub_nom->CellAttributes() ?>>
<div<?php echo $subestado->sub_nom->ViewAttributes() ?>><?php echo $subestado->sub_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($subestado->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$subestado_view->Page_Terminate();
?>
<?php

//
// Page class
//
class csubestado_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'subestado';

	// Page object name
	var $PageObjName = 'subestado_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $subestado;
		if ($subestado->UseTokenInUrl) $PageUrl .= "t=" . $subestado->TableVar . "&"; // Add page token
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
		global $objForm, $subestado;
		if ($subestado->UseTokenInUrl) {
			if ($objForm)
				return ($subestado->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($subestado->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function csubestado_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (subestado)
		$GLOBALS["subestado"] = new csubestado();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'subestado', TRUE);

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
		global $subestado;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$subestado->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$subestado->Export = $_POST["exporttype"];
		} else {
			$subestado->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $subestado->Export; // Get export parameter, used in header
		$gsExportFile = $subestado->TableVar; // Get export file, used in header
		if (@$_GET["sub_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["sub_cod"]);
		}
		if ($subestado->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($subestado->Export == "word") {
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
		global $Language, $subestado;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["sub_cod"] <> "") {
				$subestado->sub_cod->setQueryStringValue($_GET["sub_cod"]);
				$this->arRecKey["sub_cod"] = $subestado->sub_cod->QueryStringValue;
			} else {
				$sReturnUrl = "subestadolist.php"; // Return to list
			}

			// Get action
			$subestado->CurrentAction = "I"; // Display form
			switch ($subestado->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "subestadolist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($subestado->Export, array("html","word","excel","xml","csv","email"))) {
				if ($subestado->Export == "email" && $subestado->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$subestado->setExportReturnUrl($subestado->ViewUrl()); // Add key
				$this->ExportData();
				if ($subestado->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "subestadolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$subestado->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $subestado;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$subestado->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$subestado->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $subestado->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$subestado->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$subestado->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$subestado->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $subestado;

		// Call Recordset Selecting event
		$subestado->Recordset_Selecting($subestado->CurrentFilter);

		// Load List page SQL
		$sSql = $subestado->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$subestado->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $subestado;
		$sFilter = $subestado->KeyFilter();

		// Call Row Selecting event
		$subestado->Row_Selecting($sFilter);

		// Load SQL based on filter
		$subestado->CurrentFilter = $sFilter;
		$sSql = $subestado->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$subestado->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $subestado;
		$subestado->sub_cod->setDbValue($rs->fields('sub_cod'));
		$subestado->sub_sta->setDbValue($rs->fields('sub_sta'));
		$subestado->sub_nom->setDbValue($rs->fields('sub_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $subestado;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "sub_cod=" . urlencode($subestado->sub_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "sub_cod=" . urlencode($subestado->sub_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "sub_cod=" . urlencode($subestado->sub_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "sub_cod=" . urlencode($subestado->sub_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "sub_cod=" . urlencode($subestado->sub_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "sub_cod=" . urlencode($subestado->sub_cod->CurrentValue);
		$this->AddUrl = $subestado->AddUrl();
		$this->EditUrl = $subestado->EditUrl();
		$this->CopyUrl = $subestado->CopyUrl();
		$this->DeleteUrl = $subestado->DeleteUrl();
		$this->ListUrl = $subestado->ListUrl();

		// Call Row_Rendering event
		$subestado->Row_Rendering();

		// Common render codes for all row types
		// sub_cod

		$subestado->sub_cod->CellCssStyle = ""; $subestado->sub_cod->CellCssClass = "";
		$subestado->sub_cod->CellAttrs = array(); $subestado->sub_cod->ViewAttrs = array(); $subestado->sub_cod->EditAttrs = array();

		// sub_sta
		$subestado->sub_sta->CellCssStyle = ""; $subestado->sub_sta->CellCssClass = "";
		$subestado->sub_sta->CellAttrs = array(); $subestado->sub_sta->ViewAttrs = array(); $subestado->sub_sta->EditAttrs = array();

		// sub_nom
		$subestado->sub_nom->CellCssStyle = ""; $subestado->sub_nom->CellCssClass = "";
		$subestado->sub_nom->CellAttrs = array(); $subestado->sub_nom->ViewAttrs = array(); $subestado->sub_nom->EditAttrs = array();
		if ($subestado->RowType == EW_ROWTYPE_VIEW) { // View row

			// sub_cod
			$subestado->sub_cod->ViewValue = $subestado->sub_cod->CurrentValue;
			$subestado->sub_cod->CssStyle = "";
			$subestado->sub_cod->CssClass = "";
			$subestado->sub_cod->ViewCustomAttributes = "";

			// sub_sta
			if (strval($subestado->sub_sta->CurrentValue) <> "") {
				switch ($subestado->sub_sta->CurrentValue) {
					case "-1":
						$subestado->sub_sta->ViewValue = "En proceso";
						break;
					case "1":
						$subestado->sub_sta->ViewValue = "Vigente";
						break;
					case "0":
						$subestado->sub_sta->ViewValue = "Concluido";
						break;
					default:
						$subestado->sub_sta->ViewValue = $subestado->sub_sta->CurrentValue;
				}
			} else {
				$subestado->sub_sta->ViewValue = NULL;
			}
			$subestado->sub_sta->CssStyle = "";
			$subestado->sub_sta->CssClass = "";
			$subestado->sub_sta->ViewCustomAttributes = "";

			// sub_nom
			$subestado->sub_nom->ViewValue = $subestado->sub_nom->CurrentValue;
			$subestado->sub_nom->CssStyle = "";
			$subestado->sub_nom->CssClass = "";
			$subestado->sub_nom->ViewCustomAttributes = "";

			// sub_cod
			$subestado->sub_cod->HrefValue = "";
			$subestado->sub_cod->TooltipValue = "";

			// sub_sta
			$subestado->sub_sta->HrefValue = "";
			$subestado->sub_sta->TooltipValue = "";

			// sub_nom
			$subestado->sub_nom->HrefValue = "";
			$subestado->sub_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($subestado->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$subestado->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $subestado;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $subestado->SelectRecordCount();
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
		if ($subestado->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($subestado, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($subestado->sub_cod);
				$ExportDoc->ExportCaption($subestado->sub_sta);
				$ExportDoc->ExportCaption($subestado->sub_nom);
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
				$subestado->CssClass = "";
				$subestado->CssStyle = "";
				$subestado->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($subestado->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('sub_cod', $subestado->sub_cod->ExportValue($subestado->Export, $subestado->ExportOriginalValue));
					$XmlDoc->AddField('sub_sta', $subestado->sub_sta->ExportValue($subestado->Export, $subestado->ExportOriginalValue));
					$XmlDoc->AddField('sub_nom', $subestado->sub_nom->ExportValue($subestado->Export, $subestado->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($subestado->sub_cod);
					$ExportDoc->ExportField($subestado->sub_sta);
					$ExportDoc->ExportField($subestado->sub_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($subestado->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($subestado->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($subestado->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($subestado->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($subestado->ExportReturnUrl());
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
