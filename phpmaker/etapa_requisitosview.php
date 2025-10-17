<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "etapa_requisitosinfo.php" ?>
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
$etapa_requisitos_view = new cetapa_requisitos_view();
$Page =& $etapa_requisitos_view;

// Page init
$etapa_requisitos_view->Page_Init();

// Page main
$etapa_requisitos_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($etapa_requisitos->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var etapa_requisitos_view = new ew_Page("etapa_requisitos_view");

// page properties
etapa_requisitos_view.PageID = "view"; // page ID
etapa_requisitos_view.FormID = "fetapa_requisitosview"; // form ID
var EW_PAGE_ID = etapa_requisitos_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
etapa_requisitos_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
etapa_requisitos_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
etapa_requisitos_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $etapa_requisitos->TableCaption() ?>
<?php if ($etapa_requisitos->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $etapa_requisitos_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $etapa_requisitos_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $etapa_requisitos_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $etapa_requisitos_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($etapa_requisitos->Export == "") { ?>
<a href="<?php echo $etapa_requisitos_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $etapa_requisitos_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $etapa_requisitos_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $etapa_requisitos_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$etapa_requisitos_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($etapa_requisitos->etr_cod->Visible) { // etr_cod ?>
	<tr<?php echo $etapa_requisitos->etr_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $etapa_requisitos->etr_cod->FldCaption() ?></td>
		<td<?php echo $etapa_requisitos->etr_cod->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_cod->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($etapa_requisitos->etr_pet_cod->Visible) { // etr_pet_cod ?>
	<tr<?php echo $etapa_requisitos->etr_pet_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $etapa_requisitos->etr_pet_cod->FldCaption() ?></td>
		<td<?php echo $etapa_requisitos->etr_pet_cod->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_pet_cod->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_pet_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($etapa_requisitos->etr_nom->Visible) { // etr_nom ?>
	<tr<?php echo $etapa_requisitos->etr_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $etapa_requisitos->etr_nom->FldCaption() ?></td>
		<td<?php echo $etapa_requisitos->etr_nom->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_nom->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($etapa_requisitos->etr_obs->Visible) { // etr_obs ?>
	<tr<?php echo $etapa_requisitos->etr_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $etapa_requisitos->etr_obs->FldCaption() ?></td>
		<td<?php echo $etapa_requisitos->etr_obs->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_obs->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_obs->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($etapa_requisitos->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$etapa_requisitos_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cetapa_requisitos_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'etapa_requisitos';

	// Page object name
	var $PageObjName = 'etapa_requisitos_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $etapa_requisitos;
		if ($etapa_requisitos->UseTokenInUrl) $PageUrl .= "t=" . $etapa_requisitos->TableVar . "&"; // Add page token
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
		global $objForm, $etapa_requisitos;
		if ($etapa_requisitos->UseTokenInUrl) {
			if ($objForm)
				return ($etapa_requisitos->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($etapa_requisitos->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cetapa_requisitos_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (etapa_requisitos)
		$GLOBALS["etapa_requisitos"] = new cetapa_requisitos();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'etapa_requisitos', TRUE);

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
		global $etapa_requisitos;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$etapa_requisitos->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$etapa_requisitos->Export = $_POST["exporttype"];
		} else {
			$etapa_requisitos->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $etapa_requisitos->Export; // Get export parameter, used in header
		$gsExportFile = $etapa_requisitos->TableVar; // Get export file, used in header
		if (@$_GET["etr_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["etr_cod"]);
		}
		if ($etapa_requisitos->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($etapa_requisitos->Export == "word") {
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
		global $Language, $etapa_requisitos;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["etr_cod"] <> "") {
				$etapa_requisitos->etr_cod->setQueryStringValue($_GET["etr_cod"]);
				$this->arRecKey["etr_cod"] = $etapa_requisitos->etr_cod->QueryStringValue;
			} else {
				$sReturnUrl = "etapa_requisitoslist.php"; // Return to list
			}

			// Get action
			$etapa_requisitos->CurrentAction = "I"; // Display form
			switch ($etapa_requisitos->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "etapa_requisitoslist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($etapa_requisitos->Export, array("html","word","excel","xml","csv","email"))) {
				if ($etapa_requisitos->Export == "email" && $etapa_requisitos->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$etapa_requisitos->setExportReturnUrl($etapa_requisitos->ViewUrl()); // Add key
				$this->ExportData();
				if ($etapa_requisitos->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "etapa_requisitoslist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$etapa_requisitos->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $etapa_requisitos;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$etapa_requisitos->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$etapa_requisitos->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $etapa_requisitos->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$etapa_requisitos->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$etapa_requisitos->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$etapa_requisitos->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $etapa_requisitos;

		// Call Recordset Selecting event
		$etapa_requisitos->Recordset_Selecting($etapa_requisitos->CurrentFilter);

		// Load List page SQL
		$sSql = $etapa_requisitos->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$etapa_requisitos->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $etapa_requisitos;
		$sFilter = $etapa_requisitos->KeyFilter();

		// Call Row Selecting event
		$etapa_requisitos->Row_Selecting($sFilter);

		// Load SQL based on filter
		$etapa_requisitos->CurrentFilter = $sFilter;
		$sSql = $etapa_requisitos->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$etapa_requisitos->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $etapa_requisitos;
		$etapa_requisitos->etr_cod->setDbValue($rs->fields('etr_cod'));
		$etapa_requisitos->etr_pet_cod->setDbValue($rs->fields('etr_pet_cod'));
		$etapa_requisitos->etr_nom->setDbValue($rs->fields('etr_nom'));
		$etapa_requisitos->etr_obs->setDbValue($rs->fields('etr_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $etapa_requisitos;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "etr_cod=" . urlencode($etapa_requisitos->etr_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "etr_cod=" . urlencode($etapa_requisitos->etr_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "etr_cod=" . urlencode($etapa_requisitos->etr_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "etr_cod=" . urlencode($etapa_requisitos->etr_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "etr_cod=" . urlencode($etapa_requisitos->etr_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "etr_cod=" . urlencode($etapa_requisitos->etr_cod->CurrentValue);
		$this->AddUrl = $etapa_requisitos->AddUrl();
		$this->EditUrl = $etapa_requisitos->EditUrl();
		$this->CopyUrl = $etapa_requisitos->CopyUrl();
		$this->DeleteUrl = $etapa_requisitos->DeleteUrl();
		$this->ListUrl = $etapa_requisitos->ListUrl();

		// Call Row_Rendering event
		$etapa_requisitos->Row_Rendering();

		// Common render codes for all row types
		// etr_cod

		$etapa_requisitos->etr_cod->CellCssStyle = ""; $etapa_requisitos->etr_cod->CellCssClass = "";
		$etapa_requisitos->etr_cod->CellAttrs = array(); $etapa_requisitos->etr_cod->ViewAttrs = array(); $etapa_requisitos->etr_cod->EditAttrs = array();

		// etr_pet_cod
		$etapa_requisitos->etr_pet_cod->CellCssStyle = ""; $etapa_requisitos->etr_pet_cod->CellCssClass = "";
		$etapa_requisitos->etr_pet_cod->CellAttrs = array(); $etapa_requisitos->etr_pet_cod->ViewAttrs = array(); $etapa_requisitos->etr_pet_cod->EditAttrs = array();

		// etr_nom
		$etapa_requisitos->etr_nom->CellCssStyle = ""; $etapa_requisitos->etr_nom->CellCssClass = "";
		$etapa_requisitos->etr_nom->CellAttrs = array(); $etapa_requisitos->etr_nom->ViewAttrs = array(); $etapa_requisitos->etr_nom->EditAttrs = array();

		// etr_obs
		$etapa_requisitos->etr_obs->CellCssStyle = ""; $etapa_requisitos->etr_obs->CellCssClass = "";
		$etapa_requisitos->etr_obs->CellAttrs = array(); $etapa_requisitos->etr_obs->ViewAttrs = array(); $etapa_requisitos->etr_obs->EditAttrs = array();
		if ($etapa_requisitos->RowType == EW_ROWTYPE_VIEW) { // View row

			// etr_cod
			$etapa_requisitos->etr_cod->ViewValue = $etapa_requisitos->etr_cod->CurrentValue;
			$etapa_requisitos->etr_cod->CssStyle = "";
			$etapa_requisitos->etr_cod->CssClass = "";
			$etapa_requisitos->etr_cod->ViewCustomAttributes = "";

			// etr_pet_cod
			if (strval($etapa_requisitos->etr_pet_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pet_cod` = " . ew_AdjustSql($etapa_requisitos->etr_pet_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pet_nom` FROM `proceso_etapa`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$etapa_requisitos->etr_pet_cod->ViewValue = $rswrk->fields('pet_nom');
					$rswrk->Close();
				} else {
					$etapa_requisitos->etr_pet_cod->ViewValue = $etapa_requisitos->etr_pet_cod->CurrentValue;
				}
			} else {
				$etapa_requisitos->etr_pet_cod->ViewValue = NULL;
			}
			$etapa_requisitos->etr_pet_cod->CssStyle = "";
			$etapa_requisitos->etr_pet_cod->CssClass = "";
			$etapa_requisitos->etr_pet_cod->ViewCustomAttributes = "";

			// etr_nom
			$etapa_requisitos->etr_nom->ViewValue = $etapa_requisitos->etr_nom->CurrentValue;
			$etapa_requisitos->etr_nom->CssStyle = "";
			$etapa_requisitos->etr_nom->CssClass = "";
			$etapa_requisitos->etr_nom->ViewCustomAttributes = "";

			// etr_obs
			$etapa_requisitos->etr_obs->ViewValue = $etapa_requisitos->etr_obs->CurrentValue;
			$etapa_requisitos->etr_obs->CssStyle = "";
			$etapa_requisitos->etr_obs->CssClass = "";
			$etapa_requisitos->etr_obs->ViewCustomAttributes = "";

			// etr_cod
			$etapa_requisitos->etr_cod->HrefValue = "";
			$etapa_requisitos->etr_cod->TooltipValue = "";

			// etr_pet_cod
			$etapa_requisitos->etr_pet_cod->HrefValue = "";
			$etapa_requisitos->etr_pet_cod->TooltipValue = "";

			// etr_nom
			$etapa_requisitos->etr_nom->HrefValue = "";
			$etapa_requisitos->etr_nom->TooltipValue = "";

			// etr_obs
			$etapa_requisitos->etr_obs->HrefValue = "";
			$etapa_requisitos->etr_obs->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($etapa_requisitos->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$etapa_requisitos->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $etapa_requisitos;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $etapa_requisitos->SelectRecordCount();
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
		if ($etapa_requisitos->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($etapa_requisitos, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($etapa_requisitos->etr_cod);
				$ExportDoc->ExportCaption($etapa_requisitos->etr_pet_cod);
				$ExportDoc->ExportCaption($etapa_requisitos->etr_nom);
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
				$etapa_requisitos->CssClass = "";
				$etapa_requisitos->CssStyle = "";
				$etapa_requisitos->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($etapa_requisitos->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('etr_cod', $etapa_requisitos->etr_cod->ExportValue($etapa_requisitos->Export, $etapa_requisitos->ExportOriginalValue));
					$XmlDoc->AddField('etr_pet_cod', $etapa_requisitos->etr_pet_cod->ExportValue($etapa_requisitos->Export, $etapa_requisitos->ExportOriginalValue));
					$XmlDoc->AddField('etr_nom', $etapa_requisitos->etr_nom->ExportValue($etapa_requisitos->Export, $etapa_requisitos->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($etapa_requisitos->etr_cod);
					$ExportDoc->ExportField($etapa_requisitos->etr_pet_cod);
					$ExportDoc->ExportField($etapa_requisitos->etr_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($etapa_requisitos->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($etapa_requisitos->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($etapa_requisitos->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($etapa_requisitos->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($etapa_requisitos->ExportReturnUrl());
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
