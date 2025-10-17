<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "area_tematicainfo.php" ?>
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
$area_tematica_delete = new carea_tematica_delete();
$Page =& $area_tematica_delete;

// Page init
$area_tematica_delete->Page_Init();

// Page main
$area_tematica_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var area_tematica_delete = new ew_Page("area_tematica_delete");

// page properties
area_tematica_delete.PageID = "delete"; // page ID
area_tematica_delete.FormID = "farea_tematicadelete"; // form ID
var EW_PAGE_ID = area_tematica_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
area_tematica_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
area_tematica_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
area_tematica_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $area_tematica_delete->LoadRecordset())
	$area_tematica_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($area_tematica_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$area_tematica_delete->Page_Terminate("area_tematicalist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $area_tematica->TableCaption() ?><br><br>
<a href="<?php echo $area_tematica->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$area_tematica_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="area_tematica">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($area_tematica_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $area_tematica->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $area_tematica->ate_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $area_tematica->ate_nom->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$area_tematica_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$area_tematica_delete->lRecCnt++;

	// Set row properties
	$area_tematica->CssClass = "";
	$area_tematica->CssStyle = "";
	$area_tematica->RowAttrs = array();
	$area_tematica->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$area_tematica_delete->LoadRowValues($rs);

	// Render row
	$area_tematica_delete->RenderRow();
?>
	<tr<?php echo $area_tematica->RowAttributes() ?>>
		<td<?php echo $area_tematica->ate_cod->CellAttributes() ?>>
<div<?php echo $area_tematica->ate_cod->ViewAttributes() ?>><?php echo $area_tematica->ate_cod->ListViewValue() ?></div></td>
		<td<?php echo $area_tematica->ate_nom->CellAttributes() ?>>
<div<?php echo $area_tematica->ate_nom->ViewAttributes() ?>><?php echo $area_tematica->ate_nom->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$area_tematica_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class carea_tematica_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'area_tematica';

	// Page object name
	var $PageObjName = 'area_tematica_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $area_tematica;
		if ($area_tematica->UseTokenInUrl) $PageUrl .= "t=" . $area_tematica->TableVar . "&"; // Add page token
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
		global $objForm, $area_tematica;
		if ($area_tematica->UseTokenInUrl) {
			if ($objForm)
				return ($area_tematica->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($area_tematica->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function carea_tematica_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (area_tematica)
		$GLOBALS["area_tematica"] = new carea_tematica();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'area_tematica', TRUE);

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
		global $area_tematica;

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $area_tematica;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["ate_cod"] <> "") {
			$area_tematica->ate_cod->setQueryStringValue($_GET["ate_cod"]);
			if (!is_numeric($area_tematica->ate_cod->QueryStringValue))
				$this->Page_Terminate("area_tematicalist.php"); // Prevent SQL injection, exit
			$sKey .= $area_tematica->ate_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("area_tematicalist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("area_tematicalist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`ate_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in area_tematica class, area_tematicainfo.php

		$area_tematica->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$area_tematica->CurrentAction = $_POST["a_delete"];
		} else {
			$area_tematica->CurrentAction = "I"; // Display record
		}
		switch ($area_tematica->CurrentAction) {
			case "D": // Delete
				$area_tematica->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($area_tematica->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $area_tematica;
		$DeleteRows = TRUE;
		$sWrkFilter = $area_tematica->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in area_tematica class, area_tematicainfo.php

		$area_tematica->CurrentFilter = $sWrkFilter;
		$sSql = $area_tematica->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $area_tematica->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['ate_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($area_tematica->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($area_tematica->CancelMessage <> "") {
				$this->setMessage($area_tematica->CancelMessage);
				$area_tematica->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$area_tematica->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $area_tematica;

		// Call Recordset Selecting event
		$area_tematica->Recordset_Selecting($area_tematica->CurrentFilter);

		// Load List page SQL
		$sSql = $area_tematica->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$area_tematica->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $area_tematica;
		$sFilter = $area_tematica->KeyFilter();

		// Call Row Selecting event
		$area_tematica->Row_Selecting($sFilter);

		// Load SQL based on filter
		$area_tematica->CurrentFilter = $sFilter;
		$sSql = $area_tematica->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$area_tematica->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $area_tematica;
		$area_tematica->ate_cod->setDbValue($rs->fields('ate_cod'));
		$area_tematica->ate_nom->setDbValue($rs->fields('ate_nom'));
		$area_tematica->ate_des->setDbValue($rs->fields('ate_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $area_tematica;

		// Initialize URLs
		// Call Row_Rendering event

		$area_tematica->Row_Rendering();

		// Common render codes for all row types
		// ate_cod

		$area_tematica->ate_cod->CellCssStyle = ""; $area_tematica->ate_cod->CellCssClass = "";
		$area_tematica->ate_cod->CellAttrs = array(); $area_tematica->ate_cod->ViewAttrs = array(); $area_tematica->ate_cod->EditAttrs = array();

		// ate_nom
		$area_tematica->ate_nom->CellCssStyle = ""; $area_tematica->ate_nom->CellCssClass = "";
		$area_tematica->ate_nom->CellAttrs = array(); $area_tematica->ate_nom->ViewAttrs = array(); $area_tematica->ate_nom->EditAttrs = array();
		if ($area_tematica->RowType == EW_ROWTYPE_VIEW) { // View row

			// ate_cod
			$area_tematica->ate_cod->ViewValue = $area_tematica->ate_cod->CurrentValue;
			$area_tematica->ate_cod->CssStyle = "";
			$area_tematica->ate_cod->CssClass = "";
			$area_tematica->ate_cod->ViewCustomAttributes = "";

			// ate_nom
			$area_tematica->ate_nom->ViewValue = $area_tematica->ate_nom->CurrentValue;
			$area_tematica->ate_nom->CssStyle = "";
			$area_tematica->ate_nom->CssClass = "";
			$area_tematica->ate_nom->ViewCustomAttributes = "";

			// ate_cod
			$area_tematica->ate_cod->HrefValue = "";
			$area_tematica->ate_cod->TooltipValue = "";

			// ate_nom
			$area_tematica->ate_nom->HrefValue = "";
			$area_tematica->ate_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($area_tematica->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$area_tematica->Row_Rendered();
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
