<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "beneficio_tipoinfo.php" ?>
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
$beneficio_tipo_view = new cbeneficio_tipo_view();
$Page =& $beneficio_tipo_view;

// Page init
$beneficio_tipo_view->Page_Init();

// Page main
$beneficio_tipo_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($beneficio_tipo->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var beneficio_tipo_view = new ew_Page("beneficio_tipo_view");

// page properties
beneficio_tipo_view.PageID = "view"; // page ID
beneficio_tipo_view.FormID = "fbeneficio_tipoview"; // form ID
var EW_PAGE_ID = beneficio_tipo_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
beneficio_tipo_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
beneficio_tipo_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
beneficio_tipo_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $beneficio_tipo->TableCaption() ?>
<?php if ($beneficio_tipo->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $beneficio_tipo_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficio_tipo_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficio_tipo_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficio_tipo_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($beneficio_tipo->Export == "") { ?>
<a href="<?php echo $beneficio_tipo_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $beneficio_tipo_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $beneficio_tipo_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $beneficio_tipo_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$beneficio_tipo_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($beneficio_tipo->bti_cod->Visible) { // bti_cod ?>
	<tr<?php echo $beneficio_tipo->bti_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_cod->FldCaption() ?></td>
		<td<?php echo $beneficio_tipo->bti_cod->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_cod->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($beneficio_tipo->bti_nom->Visible) { // bti_nom ?>
	<tr<?php echo $beneficio_tipo->bti_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_nom->FldCaption() ?></td>
		<td<?php echo $beneficio_tipo->bti_nom->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_nom->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($beneficio_tipo->bti_des->Visible) { // bti_des ?>
	<tr<?php echo $beneficio_tipo->bti_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_des->FldCaption() ?></td>
		<td<?php echo $beneficio_tipo->bti_des->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_des->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_des->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($beneficio_tipo->bti_obs->Visible) { // bti_obs ?>
	<tr<?php echo $beneficio_tipo->bti_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_obs->FldCaption() ?></td>
		<td<?php echo $beneficio_tipo->bti_obs->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_obs->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_obs->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($beneficio_tipo->bti_uni_cod->Visible) { // bti_uni_cod ?>
	<tr<?php echo $beneficio_tipo->bti_uni_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficio_tipo->bti_uni_cod->FldCaption() ?></td>
		<td<?php echo $beneficio_tipo->bti_uni_cod->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_uni_cod->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_uni_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($beneficio_tipo->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$beneficio_tipo_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cbeneficio_tipo_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'beneficio_tipo';

	// Page object name
	var $PageObjName = 'beneficio_tipo_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $beneficio_tipo;
		if ($beneficio_tipo->UseTokenInUrl) $PageUrl .= "t=" . $beneficio_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $beneficio_tipo;
		if ($beneficio_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($beneficio_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($beneficio_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cbeneficio_tipo_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (beneficio_tipo)
		$GLOBALS["beneficio_tipo"] = new cbeneficio_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'beneficio_tipo', TRUE);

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
		global $beneficio_tipo;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$beneficio_tipo->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$beneficio_tipo->Export = $_POST["exporttype"];
		} else {
			$beneficio_tipo->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $beneficio_tipo->Export; // Get export parameter, used in header
		$gsExportFile = $beneficio_tipo->TableVar; // Get export file, used in header
		if (@$_GET["bti_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["bti_cod"]);
		}
		if ($beneficio_tipo->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($beneficio_tipo->Export == "word") {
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
		global $Language, $beneficio_tipo;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["bti_cod"] <> "") {
				$beneficio_tipo->bti_cod->setQueryStringValue($_GET["bti_cod"]);
				$this->arRecKey["bti_cod"] = $beneficio_tipo->bti_cod->QueryStringValue;
			} else {
				$sReturnUrl = "beneficio_tipolist.php"; // Return to list
			}

			// Get action
			$beneficio_tipo->CurrentAction = "I"; // Display form
			switch ($beneficio_tipo->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "beneficio_tipolist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($beneficio_tipo->Export, array("html","word","excel","xml","csv","email"))) {
				if ($beneficio_tipo->Export == "email" && $beneficio_tipo->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$beneficio_tipo->setExportReturnUrl($beneficio_tipo->ViewUrl()); // Add key
				$this->ExportData();
				if ($beneficio_tipo->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "beneficio_tipolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$beneficio_tipo->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $beneficio_tipo;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$beneficio_tipo->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$beneficio_tipo->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $beneficio_tipo->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$beneficio_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$beneficio_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$beneficio_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $beneficio_tipo;

		// Call Recordset Selecting event
		$beneficio_tipo->Recordset_Selecting($beneficio_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $beneficio_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$beneficio_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $beneficio_tipo;
		$sFilter = $beneficio_tipo->KeyFilter();

		// Call Row Selecting event
		$beneficio_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$beneficio_tipo->CurrentFilter = $sFilter;
		$sSql = $beneficio_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$beneficio_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $beneficio_tipo;
		$beneficio_tipo->bti_cod->setDbValue($rs->fields('bti_cod'));
		$beneficio_tipo->bti_nom->setDbValue($rs->fields('bti_nom'));
		$beneficio_tipo->bti_des->setDbValue($rs->fields('bti_des'));
		$beneficio_tipo->bti_obs->setDbValue($rs->fields('bti_obs'));
		$beneficio_tipo->bti_uni_cod->setDbValue($rs->fields('bti_uni_cod'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $beneficio_tipo;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "bti_cod=" . urlencode($beneficio_tipo->bti_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "bti_cod=" . urlencode($beneficio_tipo->bti_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "bti_cod=" . urlencode($beneficio_tipo->bti_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "bti_cod=" . urlencode($beneficio_tipo->bti_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "bti_cod=" . urlencode($beneficio_tipo->bti_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "bti_cod=" . urlencode($beneficio_tipo->bti_cod->CurrentValue);
		$this->AddUrl = $beneficio_tipo->AddUrl();
		$this->EditUrl = $beneficio_tipo->EditUrl();
		$this->CopyUrl = $beneficio_tipo->CopyUrl();
		$this->DeleteUrl = $beneficio_tipo->DeleteUrl();
		$this->ListUrl = $beneficio_tipo->ListUrl();

		// Call Row_Rendering event
		$beneficio_tipo->Row_Rendering();

		// Common render codes for all row types
		// bti_cod

		$beneficio_tipo->bti_cod->CellCssStyle = ""; $beneficio_tipo->bti_cod->CellCssClass = "";
		$beneficio_tipo->bti_cod->CellAttrs = array(); $beneficio_tipo->bti_cod->ViewAttrs = array(); $beneficio_tipo->bti_cod->EditAttrs = array();

		// bti_nom
		$beneficio_tipo->bti_nom->CellCssStyle = ""; $beneficio_tipo->bti_nom->CellCssClass = "";
		$beneficio_tipo->bti_nom->CellAttrs = array(); $beneficio_tipo->bti_nom->ViewAttrs = array(); $beneficio_tipo->bti_nom->EditAttrs = array();

		// bti_des
		$beneficio_tipo->bti_des->CellCssStyle = ""; $beneficio_tipo->bti_des->CellCssClass = "";
		$beneficio_tipo->bti_des->CellAttrs = array(); $beneficio_tipo->bti_des->ViewAttrs = array(); $beneficio_tipo->bti_des->EditAttrs = array();

		// bti_obs
		$beneficio_tipo->bti_obs->CellCssStyle = ""; $beneficio_tipo->bti_obs->CellCssClass = "";
		$beneficio_tipo->bti_obs->CellAttrs = array(); $beneficio_tipo->bti_obs->ViewAttrs = array(); $beneficio_tipo->bti_obs->EditAttrs = array();

		// bti_uni_cod
		$beneficio_tipo->bti_uni_cod->CellCssStyle = ""; $beneficio_tipo->bti_uni_cod->CellCssClass = "";
		$beneficio_tipo->bti_uni_cod->CellAttrs = array(); $beneficio_tipo->bti_uni_cod->ViewAttrs = array(); $beneficio_tipo->bti_uni_cod->EditAttrs = array();
		if ($beneficio_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// bti_cod
			$beneficio_tipo->bti_cod->ViewValue = $beneficio_tipo->bti_cod->CurrentValue;
			$beneficio_tipo->bti_cod->CssStyle = "";
			$beneficio_tipo->bti_cod->CssClass = "";
			$beneficio_tipo->bti_cod->ViewCustomAttributes = "";

			// bti_nom
			$beneficio_tipo->bti_nom->ViewValue = $beneficio_tipo->bti_nom->CurrentValue;
			$beneficio_tipo->bti_nom->CssStyle = "";
			$beneficio_tipo->bti_nom->CssClass = "";
			$beneficio_tipo->bti_nom->ViewCustomAttributes = "";

			// bti_des
			$beneficio_tipo->bti_des->ViewValue = $beneficio_tipo->bti_des->CurrentValue;
			$beneficio_tipo->bti_des->CssStyle = "";
			$beneficio_tipo->bti_des->CssClass = "";
			$beneficio_tipo->bti_des->ViewCustomAttributes = "";

			// bti_obs
			$beneficio_tipo->bti_obs->ViewValue = $beneficio_tipo->bti_obs->CurrentValue;
			$beneficio_tipo->bti_obs->CssStyle = "";
			$beneficio_tipo->bti_obs->CssClass = "";
			$beneficio_tipo->bti_obs->ViewCustomAttributes = "";

			// bti_uni_cod
			if (strval($beneficio_tipo->bti_uni_cod->CurrentValue) <> "") {
				$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($beneficio_tipo->bti_uni_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$beneficio_tipo->bti_uni_cod->ViewValue = $rswrk->fields('uni_nom');
					$rswrk->Close();
				} else {
					$beneficio_tipo->bti_uni_cod->ViewValue = $beneficio_tipo->bti_uni_cod->CurrentValue;
				}
			} else {
				$beneficio_tipo->bti_uni_cod->ViewValue = NULL;
			}
			$beneficio_tipo->bti_uni_cod->CssStyle = "";
			$beneficio_tipo->bti_uni_cod->CssClass = "";
			$beneficio_tipo->bti_uni_cod->ViewCustomAttributes = "";

			// bti_cod
			$beneficio_tipo->bti_cod->HrefValue = "";
			$beneficio_tipo->bti_cod->TooltipValue = "";

			// bti_nom
			$beneficio_tipo->bti_nom->HrefValue = "";
			$beneficio_tipo->bti_nom->TooltipValue = "";

			// bti_des
			$beneficio_tipo->bti_des->HrefValue = "";
			$beneficio_tipo->bti_des->TooltipValue = "";

			// bti_obs
			$beneficio_tipo->bti_obs->HrefValue = "";
			$beneficio_tipo->bti_obs->TooltipValue = "";

			// bti_uni_cod
			$beneficio_tipo->bti_uni_cod->HrefValue = "";
			$beneficio_tipo->bti_uni_cod->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($beneficio_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$beneficio_tipo->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $beneficio_tipo;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $beneficio_tipo->SelectRecordCount();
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
		if ($beneficio_tipo->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($beneficio_tipo, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($beneficio_tipo->bti_cod);
				$ExportDoc->ExportCaption($beneficio_tipo->bti_nom);
				$ExportDoc->ExportCaption($beneficio_tipo->bti_des);
				$ExportDoc->ExportCaption($beneficio_tipo->bti_uni_cod);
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
				$beneficio_tipo->CssClass = "";
				$beneficio_tipo->CssStyle = "";
				$beneficio_tipo->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($beneficio_tipo->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('bti_cod', $beneficio_tipo->bti_cod->ExportValue($beneficio_tipo->Export, $beneficio_tipo->ExportOriginalValue));
					$XmlDoc->AddField('bti_nom', $beneficio_tipo->bti_nom->ExportValue($beneficio_tipo->Export, $beneficio_tipo->ExportOriginalValue));
					$XmlDoc->AddField('bti_des', $beneficio_tipo->bti_des->ExportValue($beneficio_tipo->Export, $beneficio_tipo->ExportOriginalValue));
					$XmlDoc->AddField('bti_uni_cod', $beneficio_tipo->bti_uni_cod->ExportValue($beneficio_tipo->Export, $beneficio_tipo->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($beneficio_tipo->bti_cod);
					$ExportDoc->ExportField($beneficio_tipo->bti_nom);
					$ExportDoc->ExportField($beneficio_tipo->bti_des);
					$ExportDoc->ExportField($beneficio_tipo->bti_uni_cod);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($beneficio_tipo->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($beneficio_tipo->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($beneficio_tipo->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($beneficio_tipo->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($beneficio_tipo->ExportReturnUrl());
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
