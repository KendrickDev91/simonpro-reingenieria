<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_subareainfo.php" ?>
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
$contacto_subarea_view = new ccontacto_subarea_view();
$Page =& $contacto_subarea_view;

// Page init
$contacto_subarea_view->Page_Init();

// Page main
$contacto_subarea_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($contacto_subarea->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_subarea_view = new ew_Page("contacto_subarea_view");

// page properties
contacto_subarea_view.PageID = "view"; // page ID
contacto_subarea_view.FormID = "fcontacto_subareaview"; // form ID
var EW_PAGE_ID = contacto_subarea_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
contacto_subarea_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_subarea_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_subarea_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_subarea->TableCaption() ?>
<?php if ($contacto_subarea->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $contacto_subarea_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subarea_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subarea_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subarea_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($contacto_subarea->Export == "") { ?>
<a href="<?php echo $contacto_subarea_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $contacto_subarea_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $contacto_subarea_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $contacto_subarea_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_subarea_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($contacto_subarea->csa_cod->Visible) { // csa_cod ?>
	<tr<?php echo $contacto_subarea->csa_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subarea->csa_cod->FldCaption() ?></td>
		<td<?php echo $contacto_subarea->csa_cod->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_cod->ViewAttributes() ?>><?php echo $contacto_subarea->csa_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($contacto_subarea->csa_car_cod->Visible) { // csa_car_cod ?>
	<tr<?php echo $contacto_subarea->csa_car_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subarea->csa_car_cod->FldCaption() ?></td>
		<td<?php echo $contacto_subarea->csa_car_cod->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_car_cod->ViewAttributes() ?>><?php echo $contacto_subarea->csa_car_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($contacto_subarea->csa_nom->Visible) { // csa_nom ?>
	<tr<?php echo $contacto_subarea->csa_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subarea->csa_nom->FldCaption() ?></td>
		<td<?php echo $contacto_subarea->csa_nom->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_nom->ViewAttributes() ?>><?php echo $contacto_subarea->csa_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($contacto_subarea->csa_des->Visible) { // csa_des ?>
	<tr<?php echo $contacto_subarea->csa_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subarea->csa_des->FldCaption() ?></td>
		<td<?php echo $contacto_subarea->csa_des->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_des->ViewAttributes() ?>><?php echo $contacto_subarea->csa_des->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($contacto_subarea->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$contacto_subarea_view->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_subarea_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'contacto_subarea';

	// Page object name
	var $PageObjName = 'contacto_subarea_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_subarea;
		if ($contacto_subarea->UseTokenInUrl) $PageUrl .= "t=" . $contacto_subarea->TableVar . "&"; // Add page token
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
		global $objForm, $contacto_subarea;
		if ($contacto_subarea->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_subarea->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_subarea->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_subarea_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_subarea)
		$GLOBALS["contacto_subarea"] = new ccontacto_subarea();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_subarea', TRUE);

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
		global $contacto_subarea;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$contacto_subarea->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$contacto_subarea->Export = $_POST["exporttype"];
		} else {
			$contacto_subarea->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $contacto_subarea->Export; // Get export parameter, used in header
		$gsExportFile = $contacto_subarea->TableVar; // Get export file, used in header
		if (@$_GET["csa_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["csa_cod"]);
		}
		if ($contacto_subarea->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($contacto_subarea->Export == "word") {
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
		global $Language, $contacto_subarea;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["csa_cod"] <> "") {
				$contacto_subarea->csa_cod->setQueryStringValue($_GET["csa_cod"]);
				$this->arRecKey["csa_cod"] = $contacto_subarea->csa_cod->QueryStringValue;
			} else {
				$sReturnUrl = "contacto_subarealist.php"; // Return to list
			}

			// Get action
			$contacto_subarea->CurrentAction = "I"; // Display form
			switch ($contacto_subarea->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "contacto_subarealist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($contacto_subarea->Export, array("html","word","excel","xml","csv","email"))) {
				if ($contacto_subarea->Export == "email" && $contacto_subarea->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$contacto_subarea->setExportReturnUrl($contacto_subarea->ViewUrl()); // Add key
				$this->ExportData();
				if ($contacto_subarea->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "contacto_subarealist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$contacto_subarea->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $contacto_subarea;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$contacto_subarea->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$contacto_subarea->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $contacto_subarea->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$contacto_subarea->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$contacto_subarea->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$contacto_subarea->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $contacto_subarea;

		// Call Recordset Selecting event
		$contacto_subarea->Recordset_Selecting($contacto_subarea->CurrentFilter);

		// Load List page SQL
		$sSql = $contacto_subarea->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$contacto_subarea->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_subarea;
		$sFilter = $contacto_subarea->KeyFilter();

		// Call Row Selecting event
		$contacto_subarea->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_subarea->CurrentFilter = $sFilter;
		$sSql = $contacto_subarea->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_subarea->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_subarea;
		$contacto_subarea->csa_cod->setDbValue($rs->fields('csa_cod'));
		$contacto_subarea->csa_car_cod->setDbValue($rs->fields('csa_car_cod'));
		$contacto_subarea->csa_nom->setDbValue($rs->fields('csa_nom'));
		$contacto_subarea->csa_des->setDbValue($rs->fields('csa_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_subarea;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "csa_cod=" . urlencode($contacto_subarea->csa_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "csa_cod=" . urlencode($contacto_subarea->csa_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "csa_cod=" . urlencode($contacto_subarea->csa_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "csa_cod=" . urlencode($contacto_subarea->csa_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "csa_cod=" . urlencode($contacto_subarea->csa_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "csa_cod=" . urlencode($contacto_subarea->csa_cod->CurrentValue);
		$this->AddUrl = $contacto_subarea->AddUrl();
		$this->EditUrl = $contacto_subarea->EditUrl();
		$this->CopyUrl = $contacto_subarea->CopyUrl();
		$this->DeleteUrl = $contacto_subarea->DeleteUrl();
		$this->ListUrl = $contacto_subarea->ListUrl();

		// Call Row_Rendering event
		$contacto_subarea->Row_Rendering();

		// Common render codes for all row types
		// csa_cod

		$contacto_subarea->csa_cod->CellCssStyle = ""; $contacto_subarea->csa_cod->CellCssClass = "";
		$contacto_subarea->csa_cod->CellAttrs = array(); $contacto_subarea->csa_cod->ViewAttrs = array(); $contacto_subarea->csa_cod->EditAttrs = array();

		// csa_car_cod
		$contacto_subarea->csa_car_cod->CellCssStyle = ""; $contacto_subarea->csa_car_cod->CellCssClass = "";
		$contacto_subarea->csa_car_cod->CellAttrs = array(); $contacto_subarea->csa_car_cod->ViewAttrs = array(); $contacto_subarea->csa_car_cod->EditAttrs = array();

		// csa_nom
		$contacto_subarea->csa_nom->CellCssStyle = ""; $contacto_subarea->csa_nom->CellCssClass = "";
		$contacto_subarea->csa_nom->CellAttrs = array(); $contacto_subarea->csa_nom->ViewAttrs = array(); $contacto_subarea->csa_nom->EditAttrs = array();

		// csa_des
		$contacto_subarea->csa_des->CellCssStyle = ""; $contacto_subarea->csa_des->CellCssClass = "";
		$contacto_subarea->csa_des->CellAttrs = array(); $contacto_subarea->csa_des->ViewAttrs = array(); $contacto_subarea->csa_des->EditAttrs = array();
		if ($contacto_subarea->RowType == EW_ROWTYPE_VIEW) { // View row

			// csa_cod
			$contacto_subarea->csa_cod->ViewValue = $contacto_subarea->csa_cod->CurrentValue;
			$contacto_subarea->csa_cod->CssStyle = "";
			$contacto_subarea->csa_cod->CssClass = "";
			$contacto_subarea->csa_cod->ViewCustomAttributes = "";

			// csa_car_cod
			if (strval($contacto_subarea->csa_car_cod->CurrentValue) <> "") {
				$sFilterWrk = "`car_cod` = " . ew_AdjustSql($contacto_subarea->csa_car_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `car_nom` FROM `contacto_area`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$contacto_subarea->csa_car_cod->ViewValue = $rswrk->fields('car_nom');
					$rswrk->Close();
				} else {
					$contacto_subarea->csa_car_cod->ViewValue = $contacto_subarea->csa_car_cod->CurrentValue;
				}
			} else {
				$contacto_subarea->csa_car_cod->ViewValue = NULL;
			}
			$contacto_subarea->csa_car_cod->CssStyle = "";
			$contacto_subarea->csa_car_cod->CssClass = "";
			$contacto_subarea->csa_car_cod->ViewCustomAttributes = "";

			// csa_nom
			$contacto_subarea->csa_nom->ViewValue = $contacto_subarea->csa_nom->CurrentValue;
			$contacto_subarea->csa_nom->CssStyle = "";
			$contacto_subarea->csa_nom->CssClass = "";
			$contacto_subarea->csa_nom->ViewCustomAttributes = "";

			// csa_des
			$contacto_subarea->csa_des->ViewValue = $contacto_subarea->csa_des->CurrentValue;
			$contacto_subarea->csa_des->CssStyle = "";
			$contacto_subarea->csa_des->CssClass = "";
			$contacto_subarea->csa_des->ViewCustomAttributes = "";

			// csa_cod
			$contacto_subarea->csa_cod->HrefValue = "";
			$contacto_subarea->csa_cod->TooltipValue = "";

			// csa_car_cod
			$contacto_subarea->csa_car_cod->HrefValue = "";
			$contacto_subarea->csa_car_cod->TooltipValue = "";

			// csa_nom
			$contacto_subarea->csa_nom->HrefValue = "";
			$contacto_subarea->csa_nom->TooltipValue = "";

			// csa_des
			$contacto_subarea->csa_des->HrefValue = "";
			$contacto_subarea->csa_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($contacto_subarea->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_subarea->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $contacto_subarea;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $contacto_subarea->SelectRecordCount();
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
		if ($contacto_subarea->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($contacto_subarea, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($contacto_subarea->csa_cod);
				$ExportDoc->ExportCaption($contacto_subarea->csa_car_cod);
				$ExportDoc->ExportCaption($contacto_subarea->csa_nom);
				$ExportDoc->ExportCaption($contacto_subarea->csa_des);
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
				$contacto_subarea->CssClass = "";
				$contacto_subarea->CssStyle = "";
				$contacto_subarea->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($contacto_subarea->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('csa_cod', $contacto_subarea->csa_cod->ExportValue($contacto_subarea->Export, $contacto_subarea->ExportOriginalValue));
					$XmlDoc->AddField('csa_car_cod', $contacto_subarea->csa_car_cod->ExportValue($contacto_subarea->Export, $contacto_subarea->ExportOriginalValue));
					$XmlDoc->AddField('csa_nom', $contacto_subarea->csa_nom->ExportValue($contacto_subarea->Export, $contacto_subarea->ExportOriginalValue));
					$XmlDoc->AddField('csa_des', $contacto_subarea->csa_des->ExportValue($contacto_subarea->Export, $contacto_subarea->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($contacto_subarea->csa_cod);
					$ExportDoc->ExportField($contacto_subarea->csa_car_cod);
					$ExportDoc->ExportField($contacto_subarea->csa_nom);
					$ExportDoc->ExportField($contacto_subarea->csa_des);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($contacto_subarea->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($contacto_subarea->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($contacto_subarea->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($contacto_subarea->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($contacto_subarea->ExportReturnUrl());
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
