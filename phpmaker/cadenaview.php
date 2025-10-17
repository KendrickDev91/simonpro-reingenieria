<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "cadenainfo.php" ?>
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
$cadena_view = new ccadena_view();
$Page =& $cadena_view;

// Page init
$cadena_view->Page_Init();

// Page main
$cadena_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($cadena->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var cadena_view = new ew_Page("cadena_view");

// page properties
cadena_view.PageID = "view"; // page ID
cadena_view.FormID = "fcadenaview"; // form ID
var EW_PAGE_ID = cadena_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
cadena_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
cadena_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
cadena_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $cadena->TableCaption() ?>
<?php if ($cadena->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $cadena_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $cadena_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $cadena_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $cadena_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($cadena->Export == "") { ?>
<a href="<?php echo $cadena_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $cadena_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $cadena_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $cadena_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$cadena_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($cadena->cad_cod->Visible) { // cad_cod ?>
	<tr<?php echo $cadena->cad_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $cadena->cad_cod->FldCaption() ?></td>
		<td<?php echo $cadena->cad_cod->CellAttributes() ?>>
<div<?php echo $cadena->cad_cod->ViewAttributes() ?>><?php echo $cadena->cad_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($cadena->cd_pgr_cod->Visible) { // cd_pgr_cod ?>
	<tr<?php echo $cadena->cd_pgr_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $cadena->cd_pgr_cod->FldCaption() ?></td>
		<td<?php echo $cadena->cd_pgr_cod->CellAttributes() ?>>
<div<?php echo $cadena->cd_pgr_cod->ViewAttributes() ?>><?php echo $cadena->cd_pgr_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($cadena->cad_nom->Visible) { // cad_nom ?>
	<tr<?php echo $cadena->cad_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $cadena->cad_nom->FldCaption() ?></td>
		<td<?php echo $cadena->cad_nom->CellAttributes() ?>>
<div<?php echo $cadena->cad_nom->ViewAttributes() ?>><?php echo $cadena->cad_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($cadena->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$cadena_view->Page_Terminate();
?>
<?php

//
// Page class
//
class ccadena_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'cadena';

	// Page object name
	var $PageObjName = 'cadena_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $cadena;
		if ($cadena->UseTokenInUrl) $PageUrl .= "t=" . $cadena->TableVar . "&"; // Add page token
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
		global $objForm, $cadena;
		if ($cadena->UseTokenInUrl) {
			if ($objForm)
				return ($cadena->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($cadena->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccadena_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (cadena)
		$GLOBALS["cadena"] = new ccadena();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'cadena', TRUE);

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
		global $cadena;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$cadena->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$cadena->Export = $_POST["exporttype"];
		} else {
			$cadena->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $cadena->Export; // Get export parameter, used in header
		$gsExportFile = $cadena->TableVar; // Get export file, used in header
		if (@$_GET["cad_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["cad_cod"]);
		}
		if ($cadena->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($cadena->Export == "word") {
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
		global $Language, $cadena;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["cad_cod"] <> "") {
				$cadena->cad_cod->setQueryStringValue($_GET["cad_cod"]);
				$this->arRecKey["cad_cod"] = $cadena->cad_cod->QueryStringValue;
			} else {
				$sReturnUrl = "cadenalist.php"; // Return to list
			}

			// Get action
			$cadena->CurrentAction = "I"; // Display form
			switch ($cadena->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "cadenalist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($cadena->Export, array("html","word","excel","xml","csv","email"))) {
				if ($cadena->Export == "email" && $cadena->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$cadena->setExportReturnUrl($cadena->ViewUrl()); // Add key
				$this->ExportData();
				if ($cadena->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "cadenalist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$cadena->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $cadena;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$cadena->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$cadena->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $cadena->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$cadena->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$cadena->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$cadena->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $cadena;

		// Call Recordset Selecting event
		$cadena->Recordset_Selecting($cadena->CurrentFilter);

		// Load List page SQL
		$sSql = $cadena->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$cadena->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $cadena;
		$sFilter = $cadena->KeyFilter();

		// Call Row Selecting event
		$cadena->Row_Selecting($sFilter);

		// Load SQL based on filter
		$cadena->CurrentFilter = $sFilter;
		$sSql = $cadena->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$cadena->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $cadena;
		$cadena->cad_cod->setDbValue($rs->fields('cad_cod'));
		$cadena->cd_pgr_cod->setDbValue($rs->fields('cd_pgr_cod'));
		$cadena->cad_nom->setDbValue($rs->fields('cad_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $cadena;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "cad_cod=" . urlencode($cadena->cad_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "cad_cod=" . urlencode($cadena->cad_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "cad_cod=" . urlencode($cadena->cad_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "cad_cod=" . urlencode($cadena->cad_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "cad_cod=" . urlencode($cadena->cad_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "cad_cod=" . urlencode($cadena->cad_cod->CurrentValue);
		$this->AddUrl = $cadena->AddUrl();
		$this->EditUrl = $cadena->EditUrl();
		$this->CopyUrl = $cadena->CopyUrl();
		$this->DeleteUrl = $cadena->DeleteUrl();
		$this->ListUrl = $cadena->ListUrl();

		// Call Row_Rendering event
		$cadena->Row_Rendering();

		// Common render codes for all row types
		// cad_cod

		$cadena->cad_cod->CellCssStyle = ""; $cadena->cad_cod->CellCssClass = "";
		$cadena->cad_cod->CellAttrs = array(); $cadena->cad_cod->ViewAttrs = array(); $cadena->cad_cod->EditAttrs = array();

		// cd_pgr_cod
		$cadena->cd_pgr_cod->CellCssStyle = ""; $cadena->cd_pgr_cod->CellCssClass = "";
		$cadena->cd_pgr_cod->CellAttrs = array(); $cadena->cd_pgr_cod->ViewAttrs = array(); $cadena->cd_pgr_cod->EditAttrs = array();

		// cad_nom
		$cadena->cad_nom->CellCssStyle = ""; $cadena->cad_nom->CellCssClass = "";
		$cadena->cad_nom->CellAttrs = array(); $cadena->cad_nom->ViewAttrs = array(); $cadena->cad_nom->EditAttrs = array();
		if ($cadena->RowType == EW_ROWTYPE_VIEW) { // View row

			// cad_cod
			$cadena->cad_cod->ViewValue = $cadena->cad_cod->CurrentValue;
			$cadena->cad_cod->CssStyle = "";
			$cadena->cad_cod->CssClass = "";
			$cadena->cad_cod->ViewCustomAttributes = "";

			// cd_pgr_cod
			if (strval($cadena->cd_pgr_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pgr_cod` = " . ew_AdjustSql($cadena->cd_pgr_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pgr_nom` FROM `programa`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$cadena->cd_pgr_cod->ViewValue = $rswrk->fields('pgr_nom');
					$rswrk->Close();
				} else {
					$cadena->cd_pgr_cod->ViewValue = $cadena->cd_pgr_cod->CurrentValue;
				}
			} else {
				$cadena->cd_pgr_cod->ViewValue = NULL;
			}
			$cadena->cd_pgr_cod->CssStyle = "";
			$cadena->cd_pgr_cod->CssClass = "";
			$cadena->cd_pgr_cod->ViewCustomAttributes = "";

			// cad_nom
			$cadena->cad_nom->ViewValue = $cadena->cad_nom->CurrentValue;
			$cadena->cad_nom->CssStyle = "";
			$cadena->cad_nom->CssClass = "";
			$cadena->cad_nom->ViewCustomAttributes = "";

			// cad_cod
			$cadena->cad_cod->HrefValue = "";
			$cadena->cad_cod->TooltipValue = "";

			// cd_pgr_cod
			$cadena->cd_pgr_cod->HrefValue = "";
			$cadena->cd_pgr_cod->TooltipValue = "";

			// cad_nom
			$cadena->cad_nom->HrefValue = "";
			$cadena->cad_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($cadena->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$cadena->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $cadena;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $cadena->SelectRecordCount();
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
		if ($cadena->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($cadena, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($cadena->cad_cod);
				$ExportDoc->ExportCaption($cadena->cd_pgr_cod);
				$ExportDoc->ExportCaption($cadena->cad_nom);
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
				$cadena->CssClass = "";
				$cadena->CssStyle = "";
				$cadena->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($cadena->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('cad_cod', $cadena->cad_cod->ExportValue($cadena->Export, $cadena->ExportOriginalValue));
					$XmlDoc->AddField('cd_pgr_cod', $cadena->cd_pgr_cod->ExportValue($cadena->Export, $cadena->ExportOriginalValue));
					$XmlDoc->AddField('cad_nom', $cadena->cad_nom->ExportValue($cadena->Export, $cadena->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($cadena->cad_cod);
					$ExportDoc->ExportField($cadena->cd_pgr_cod);
					$ExportDoc->ExportField($cadena->cad_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($cadena->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($cadena->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($cadena->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($cadena->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($cadena->ExportReturnUrl());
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
